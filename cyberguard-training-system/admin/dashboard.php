<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$stats = [];
$stats['users'] = (int)$pdo->query('SELECT COUNT(*) FROM users WHERE role="user"')->fetchColumn();
$stats['courses'] = (int)$pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
$stats['lessons'] = (int)$pdo->query('SELECT COUNT(*) FROM lessons')->fetchColumn();
$stats['quizzes'] = (int)$pdo->query('SELECT COUNT(*) FROM quizzes')->fetchColumn();
$stats['certificates'] = (int)$pdo->query('SELECT COUNT(*) FROM certificates')->fetchColumn();
$stats['enrollments'] = (int)$pdo->query('SELECT COUNT(*) FROM enrollments')->fetchColumn();

$recentUsers = $pdo->query('SELECT * FROM users ORDER BY created_at DESC LIMIT 5')->fetchAll();
$recentAttempts = $pdo->query('SELECT qa.*, u.full_name, q.title FROM quiz_attempts qa JOIN users u ON qa.user_id=u.id JOIN quizzes q ON qa.quiz_id=q.id ORDER BY qa.attempted_at DESC LIMIT 5')->fetchAll();
$recentLogs = $pdo->query('SELECT al.*, u.full_name FROM audit_logs al LEFT JOIN users u ON al.user_id=u.id ORDER BY al.created_at DESC LIMIT 8')->fetchAll();

$userGrowth = $pdo->query("SELECT DATE_FORMAT(created_at,'%b') as m, COUNT(*) as c FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY MONTH(created_at) ORDER BY created_at")->fetchAll();
$courseCompletion = $pdo->query("SELECT status, COUNT(*) as c FROM enrollments GROUP BY status")->fetchAll();
$quizPerf = $pdo->query("SELECT q.title, AVG(qa.score*100.0/NULLIF(qa.total_marks,0)) as avg FROM quiz_attempts qa JOIN quizzes q ON qa.quiz_id=q.id GROUP BY q.id LIMIT 5")->fetchAll();
$certIssued = $pdo->query("SELECT DATE_FORMAT(issued_date,'%b') as m, COUNT(*) as c FROM certificates WHERE issued_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY MONTH(issued_date)")->fetchAll();
$cityData = $pdo->query("SELECT city, COUNT(*) as c FROM users WHERE role='user' GROUP BY city ORDER BY c DESC LIMIT 7")->fetchAll();

$chartData = [
    'userGrowth' => ['labels' => array_column($userGrowth, 'm') ?: ['Jan','Feb','Mar'], 'values' => array_map('intval', array_column($userGrowth, 'c')) ?: [0,0,0]],
    'courseCompletion' => ['labels' => array_column($courseCompletion, 'status'), 'values' => array_map('intval', array_column($courseCompletion, 'c'))],
    'quizPerformance' => ['labels' => array_column($quizPerf, 'title'), 'values' => array_map(fn($v) => round((float)$v), array_column($quizPerf, 'avg'))],
    'certificates' => ['labels' => array_column($certIssued, 'm') ?: ['Jan'], 'values' => array_map('intval', array_column($certIssued, 'c')) ?: [0]],
    'cityAnalytics' => ['labels' => array_column($cityData, 'city'), 'values' => array_map('intval', array_column($cityData, 'c'))],
];

$pageTitle = 'Admin Dashboard';
$extraScripts = '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script><script src="'.BASE_URL.'/assets/js/charts.js"></script><script>document.addEventListener("DOMContentLoaded",function(){initAdminCharts('.json_encode($chartData).');});</script>';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div class="dashboard-main">
    <div class="dashboard-topbar">
        <h2>Dashboard</h2>
        <span>Welcome, <?= e($_SESSION['user_name']) ?></span>
    </div>
    <div class="dashboard-content">
        <div class="dashboard-stats">
            <div class="card dashboard-stat"><div class="icon green"><i class="fas fa-users"></i></div><div><div class="value"><?= $stats['users'] ?></div><div class="label">Total Users</div></div></div>
            <div class="card dashboard-stat"><div class="icon blue"><i class="fas fa-book"></i></div><div><div class="value"><?= $stats['courses'] ?></div><div class="label">Courses</div></div></div>
            <div class="card dashboard-stat"><div class="icon orange"><i class="fas fa-play-circle"></i></div><div><div class="value"><?= $stats['lessons'] ?></div><div class="label">Lessons</div></div></div>
            <div class="card dashboard-stat"><div class="icon green"><i class="fas fa-question-circle"></i></div><div><div class="value"><?= $stats['quizzes'] ?></div><div class="label">Quizzes</div></div></div>
            <div class="card dashboard-stat"><div class="icon blue"><i class="fas fa-certificate"></i></div><div><div class="value"><?= $stats['certificates'] ?></div><div class="label">Certificates</div></div></div>
            <div class="card dashboard-stat"><div class="icon orange"><i class="fas fa-user-graduate"></i></div><div><div class="value"><?= $stats['enrollments'] ?></div><div class="label">Enrollments</div></div></div>
        </div>

        <div class="charts-grid">
            <div class="card"><h3>User Growth</h3><div class="chart-container"><canvas id="userGrowthChart"></canvas></div></div>
            <div class="card"><h3>Course Completion</h3><div class="chart-container"><canvas id="courseCompletionChart"></canvas></div></div>
            <div class="card"><h3>Quiz Performance</h3><div class="chart-container"><canvas id="quizPerformanceChart"></canvas></div></div>
            <div class="card"><h3>Certificates Issued</h3><div class="chart-container"><canvas id="certificatesChart"></canvas></div></div>
            <div class="card"><h3>Users by City</h3><div class="chart-container"><canvas id="cityChart"></canvas></div></div>
        </div>

        <div class="grid-2 mt-3">
            <div class="card">
                <h3>Recent Users</h3>
                <table class="data-table mt-2"><thead><tr><th>Name</th><th>Email</th><th>City</th><th>Date</th></tr></thead><tbody>
                <?php foreach ($recentUsers as $u): ?><tr><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['city']) ?></td><td><?= date('M j', strtotime($u['created_at'])) ?></td></tr><?php endforeach; ?>
                </tbody></table>
            </div>
            <div class="card">
                <h3>Recent Quiz Attempts</h3>
                <table class="data-table mt-2"><thead><tr><th>User</th><th>Quiz</th><th>Score</th><th>Status</th></tr></thead><tbody>
                <?php foreach ($recentAttempts as $a): ?><tr><td><?= e($a['full_name']) ?></td><td><?= e($a['title']) ?></td><td><?= $a['score'] ?>/<?= $a['total_marks'] ?></td><td><span class="badge badge-<?= $a['status']==='passed'?'success':'danger' ?>"><?= $a['status'] ?></span></td></tr><?php endforeach; ?>
                </tbody></table>
            </div>
        </div>

        <div class="card mt-3">
            <h3>Recent Activity</h3>
            <table class="data-table mt-2"><thead><tr><th>User</th><th>Action</th><th>IP</th><th>Time</th></tr></thead><tbody>
            <?php foreach ($recentLogs as $log): ?><tr><td><?= e($log['full_name'] ?? 'System') ?></td><td><?= e($log['action']) ?></td><td><?= e($log['ip_address']) ?></td><td><?= timeAgo($log['created_at']) ?></td></tr><?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
</div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
