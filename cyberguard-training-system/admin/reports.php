<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$report = $_GET['report'] ?? 'users';

$pageTitle = 'Reports & Analytics';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div class="dashboard-main">
<div class="dashboard-topbar"><h2>Reports & Analytics</h2></div>
<div class="dashboard-content print-report">
<div class="print-header print-only"><h1><?= e(getSetting('site_name')) ?></h1><h2>Analytics Report</h2><p>Generated: <?= date('Y-m-d H:i:s') ?></p></div>

<div class="page-header"><h1>Reports</h1>
<div class="page-actions no-print">
<button onclick="window.print()" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i> Print</button>
</div></div>

<div class="card-grid no-print mb-3">
<?php
$reports = [
    'users' => ['Users Report', 'fas fa-users'],
    'courses' => ['Courses Report', 'fas fa-book'],
    'enrollments' => ['Enrollments Report', 'fas fa-user-graduate'],
    'quiz_results' => ['Quiz Results', 'fas fa-question-circle'],
    'certificates' => ['Certificates Report', 'fas fa-certificate'],
    'progress' => ['User Progress', 'fas fa-chart-line'],
    'city' => ['City/Location Report', 'fas fa-map-marker-alt'],
    'analytics' => ['Analytics Summary', 'fas fa-chart-pie'],
];
foreach ($reports as $key => $info): ?>
<a href="?report=<?= $key ?>" class="card feature-card" style="text-decoration:none;color:inherit;<?= $report===$key?'border-color:var(--accent)':'' ?>">
    <i class="<?= $info[1] ?>" style="color:var(--accent)"></i>
    <h3><?= $info[0] ?></h3>
    <div class="mt-2">
        <span class="btn btn-sm btn-secondary" onclick="event.preventDefault();window.open('<?= BASE_URL ?>/exports/export.php?report=<?= $key ?>&type=csv')">CSV</span>
        <span class="btn btn-sm btn-secondary" onclick="event.preventDefault();window.open('<?= BASE_URL ?>/exports/export.php?report=<?= $key ?>&type=excel')">Excel</span>
        <span class="btn btn-sm btn-secondary" onclick="event.preventDefault();window.open('<?= BASE_URL ?>/exports/export.php?report=<?= $key ?>&type=pdf')">PDF</span>
    </div>
</a>
<?php endforeach; ?>
</div>

<div class="card">
<h3><?= e($reports[$report][0] ?? 'Report') ?></h3>
<div class="table-responsive mt-2">
<?php
switch ($report) {
    case 'users':
        $rows = $pdo->query('SELECT id, full_name, email, phone, city, role, status, created_at FROM users ORDER BY created_at DESC')->fetchAll();
        echo '<table class="data-table"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>City</th><th>Role</th><th>Status</th></tr></thead><tbody>';
        foreach ($rows as $r) echo '<tr><td>'.$r['id'].'</td><td>'.e($r['full_name']).'</td><td>'.e($r['email']).'</td><td>'.e($r['city']).'</td><td>'.$r['role'].'</td><td>'.$r['status'].'</td></tr>';
        echo '</tbody></table>'; break;
    case 'courses':
        $rows = $pdo->query('SELECT title, category, status, created_at FROM courses ORDER BY title')->fetchAll();
        echo '<table class="data-table"><thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Created</th></tr></thead><tbody>';
        foreach ($rows as $r) echo '<tr><td>'.e($r['title']).'</td><td>'.e($r['category']).'</td><td>'.$r['status'].'</td><td>'.date('M j, Y',strtotime($r['created_at'])).'</td></tr>';
        echo '</tbody></table>'; break;
    case 'enrollments':
        $rows = $pdo->query('SELECT u.full_name, c.title, e.status, e.progress_percentage, e.enrolled_at FROM enrollments e JOIN users u ON e.user_id=u.id JOIN courses c ON e.course_id=c.id ORDER BY e.enrolled_at DESC')->fetchAll();
        echo '<table class="data-table"><thead><tr><th>User</th><th>Course</th><th>Status</th><th>Progress</th><th>Date</th></tr></thead><tbody>';
        foreach ($rows as $r) echo '<tr><td>'.e($r['full_name']).'</td><td>'.e($r['title']).'</td><td>'.$r['status'].'</td><td>'.$r['progress_percentage'].'%</td><td>'.date('M j, Y',strtotime($r['enrolled_at'])).'</td></tr>';
        echo '</tbody></table>'; break;
    case 'quiz_results':
        $rows = $pdo->query('SELECT u.full_name, q.title, qa.score, qa.total_marks, qa.status, qa.attempted_at FROM quiz_attempts qa JOIN users u ON qa.user_id=u.id JOIN quizzes q ON qa.quiz_id=q.id ORDER BY qa.attempted_at DESC')->fetchAll();
        echo '<table class="data-table"><thead><tr><th>User</th><th>Quiz</th><th>Score</th><th>Status</th><th>Date</th></tr></thead><tbody>';
        foreach ($rows as $r) echo '<tr><td>'.e($r['full_name']).'</td><td>'.e($r['title']).'</td><td>'.$r['score'].'/'.$r['total_marks'].'</td><td>'.$r['status'].'</td><td>'.date('M j, Y',strtotime($r['attempted_at'])).'</td></tr>';
        echo '</tbody></table>'; break;
    case 'certificates':
        $rows = $pdo->query('SELECT cert.certificate_id, u.full_name, c.title, cert.issued_date FROM certificates cert JOIN users u ON cert.user_id=u.id JOIN courses c ON cert.course_id=c.id ORDER BY cert.issued_date DESC')->fetchAll();
        echo '<table class="data-table"><thead><tr><th>ID</th><th>User</th><th>Course</th><th>Issued</th></tr></thead><tbody>';
        foreach ($rows as $r) echo '<tr><td>'.e($r['certificate_id']).'</td><td>'.e($r['full_name']).'</td><td>'.e($r['title']).'</td><td>'.date('M j, Y',strtotime($r['issued_date'])).'</td></tr>';
        echo '</tbody></table>'; break;
    case 'progress':
        $rows = $pdo->query('SELECT u.full_name, c.title, e.progress_percentage, e.status FROM enrollments e JOIN users u ON e.user_id=u.id JOIN courses c ON e.course_id=c.id ORDER BY e.progress_percentage DESC')->fetchAll();
        echo '<table class="data-table"><thead><tr><th>User</th><th>Course</th><th>Progress</th><th>Status</th></tr></thead><tbody>';
        foreach ($rows as $r) echo '<tr><td>'.e($r['full_name']).'</td><td>'.e($r['title']).'</td><td>'.$r['progress_percentage'].'%</td><td>'.$r['status'].'</td></tr>';
        echo '</tbody></table>'; break;
    case 'city':
        $rows = $pdo->query("SELECT city, COUNT(*) as cnt FROM users WHERE role='user' GROUP BY city ORDER BY cnt DESC")->fetchAll();
        echo '<table class="data-table"><thead><tr><th>City</th><th>Users</th></tr></thead><tbody>';
        foreach ($rows as $r) echo '<tr><td>'.e($r['city']).'</td><td>'.$r['cnt'].'</td></tr>';
        echo '</tbody></table>'; break;
    case 'analytics':
        echo '<div class="dashboard-stats">';
        $items = [['Users',$pdo->query('SELECT COUNT(*) FROM users WHERE role="user"')->fetchColumn()],['Courses',$pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn()],['Enrollments',$pdo->query('SELECT COUNT(*) FROM enrollments')->fetchColumn()],['Certificates',$pdo->query('SELECT COUNT(*) FROM certificates')->fetchColumn()],['Quiz Attempts',$pdo->query('SELECT COUNT(*) FROM quiz_attempts')->fetchColumn()],['Completed Courses',$pdo->query('SELECT COUNT(*) FROM enrollments WHERE status="completed"')->fetchColumn()]];
        foreach ($items as $item) echo '<div class="card dashboard-stat"><div><div class="value">'.$item[1].'</div><div class="label">'.$item[0].'</div></div></div>';
        echo '</div>'; break;
}
?>
</div></div>
</div></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
