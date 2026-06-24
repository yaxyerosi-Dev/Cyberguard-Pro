<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$report = $_GET['report'] ?? 'users';
$type = $_GET['type'] ?? 'csv';

$headers = [];
$rows = [];
$title = 'Report';
$filename = $report . '_' . date('Y-m-d') . '.' . ($type === 'excel' ? 'xls' : ($type === 'pdf' ? 'html' : 'csv'));

switch ($report) {
    case 'users':
        $title = 'Users Report';
        $headers = ['ID', 'Name', 'Email', 'Phone', 'City', 'Role', 'Status', 'Registered'];
        $data = $pdo->query('SELECT id, full_name, email, phone, city, role, status, created_at FROM users ORDER BY created_at DESC')->fetchAll();
        foreach ($data as $r) $rows[] = [$r['id'], $r['full_name'], $r['email'], $r['phone'], $r['city'], $r['role'], $r['status'], $r['created_at']];
        break;
    case 'courses':
        $title = 'Courses Report';
        $headers = ['Title', 'Category', 'Status', 'Created'];
        $data = $pdo->query('SELECT title, category, status, created_at FROM courses ORDER BY title')->fetchAll();
        foreach ($data as $r) $rows[] = [$r['title'], $r['category'], $r['status'], $r['created_at']];
        break;
    case 'enrollments':
        $title = 'Enrollments Report';
        $headers = ['User', 'Course', 'Status', 'Progress', 'Enrolled', 'Completed'];
        $data = $pdo->query('SELECT u.full_name, c.title, e.status, e.progress_percentage, e.enrolled_at, e.completed_at FROM enrollments e JOIN users u ON e.user_id=u.id JOIN courses c ON e.course_id=c.id ORDER BY e.enrolled_at DESC')->fetchAll();
        foreach ($data as $r) $rows[] = [$r['full_name'], $r['title'], $r['status'], $r['progress_percentage'].'%', $r['enrolled_at'], $r['completed_at'] ?? '-'];
        break;
    case 'quiz_results':
        $title = 'Quiz Results Report';
        $headers = ['User', 'Quiz', 'Score', 'Total', 'Status', 'Date'];
        $data = $pdo->query('SELECT u.full_name, q.title, qa.score, qa.total_marks, qa.status, qa.attempted_at FROM quiz_attempts qa JOIN users u ON qa.user_id=u.id JOIN quizzes q ON qa.quiz_id=q.id ORDER BY qa.attempted_at DESC')->fetchAll();
        foreach ($data as $r) $rows[] = [$r['full_name'], $r['title'], $r['score'], $r['total_marks'], $r['status'], $r['attempted_at']];
        break;
    case 'certificates':
        $title = 'Certificates Report';
        $headers = ['Certificate ID', 'User', 'Course', 'Issued Date'];
        $data = $pdo->query('SELECT cert.certificate_id, u.full_name, c.title, cert.issued_date FROM certificates cert JOIN users u ON cert.user_id=u.id JOIN courses c ON cert.course_id=c.id ORDER BY cert.issued_date DESC')->fetchAll();
        foreach ($data as $r) $rows[] = [$r['certificate_id'], $r['full_name'], $r['title'], $r['issued_date']];
        break;
    case 'progress':
        $title = 'User Progress Report';
        $headers = ['User', 'Course', 'Progress', 'Status'];
        $data = $pdo->query('SELECT u.full_name, c.title, e.progress_percentage, e.status FROM enrollments e JOIN users u ON e.user_id=u.id JOIN courses c ON e.course_id=c.id ORDER BY e.progress_percentage DESC')->fetchAll();
        foreach ($data as $r) $rows[] = [$r['full_name'], $r['title'], $r['progress_percentage'].'%', $r['status']];
        break;
    case 'city':
        $title = 'City/Location Report';
        $headers = ['City', 'User Count'];
        $data = $pdo->query("SELECT city, COUNT(*) as cnt FROM users WHERE role='user' GROUP BY city ORDER BY cnt DESC")->fetchAll();
        foreach ($data as $r) $rows[] = [$r['city'], $r['cnt']];
        break;
    case 'analytics':
        $title = 'Analytics Summary';
        $headers = ['Metric', 'Value'];
        $rows = [
            ['Total Users', $pdo->query('SELECT COUNT(*) FROM users WHERE role="user"')->fetchColumn()],
            ['Total Courses', $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn()],
            ['Total Enrollments', $pdo->query('SELECT COUNT(*) FROM enrollments')->fetchColumn()],
            ['Completed Courses', $pdo->query('SELECT COUNT(*) FROM enrollments WHERE status="completed"')->fetchColumn()],
            ['Certificates Issued', $pdo->query('SELECT COUNT(*) FROM certificates')->fetchColumn()],
            ['Quiz Attempts', $pdo->query('SELECT COUNT(*) FROM quiz_attempts')->fetchColumn()],
        ];
        break;
    default:
        redirect(BASE_URL . '/admin/reports.php');
}

switch ($type) {
    case 'csv': exportCSV($headers, $rows, $filename); break;
    case 'excel': exportExcel($headers, $rows, $filename, $title); break;
    case 'pdf': exportPDF($headers, $rows, $filename, $title); break;
    default: exportCSV($headers, $rows, $filename);
}
