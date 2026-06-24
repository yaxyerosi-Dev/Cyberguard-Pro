<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM quizzes WHERE id = ?')->execute([(int)$_GET['delete']]);
    setFlash('success', 'Quiz deleted.');
    redirect(BASE_URL . '/admin/quizzes.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $data = [(int)$_POST['course_id'], trim($_POST['title']??''), (int)($_POST['passing_score']??70), (int)($_POST['duration_minutes']??30)];
    if ($id) {
        $pdo->prepare('UPDATE quizzes SET course_id=?,title=?,passing_score=?,duration_minutes=? WHERE id=?')->execute([...$data, $id]);
    } else {
        $pdo->prepare('INSERT INTO quizzes (course_id,title,passing_score,duration_minutes) VALUES (?,?,?,?)')->execute($data);
    }
    setFlash('success', 'Quiz saved.');
    redirect(BASE_URL . '/admin/quizzes.php');
}

$quizzes = $pdo->query('SELECT q.*, c.title as course_title, (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id=q.id) as qcount, (SELECT COUNT(*) FROM quiz_attempts WHERE quiz_id=q.id) as attempts FROM quizzes q JOIN courses c ON q.course_id=c.id ORDER BY q.created_at DESC')->fetchAll();
$courses = $pdo->query('SELECT id, title FROM courses ORDER BY title')->fetchAll();
$edit = null;
if (isset($_GET['edit'])) { $stmt = $pdo->prepare('SELECT * FROM quizzes WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit = $stmt->fetch(); }

$pageTitle = 'Manage Quizzes';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div class="dashboard-main">
<div class="dashboard-topbar"><h2>Quiz Management</h2></div>
<div class="dashboard-content">
<div class="page-header"><h1>Quizzes</h1>
<button class="btn btn-primary btn-sm" onclick="document.getElementById('quizModal').classList.add('active')"><i class="fas fa-plus"></i> Add Quiz</button></div>
<div class="card"><table class="data-table"><thead><tr><th>Title</th><th>Course</th><th>Questions</th><th>Pass %</th><th>Attempts</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($quizzes as $q): ?>
<tr><td><?= e($q['title']) ?></td><td><?= e($q['course_title']) ?></td><td><?= $q['qcount'] ?></td><td><?= $q['passing_score'] ?>%</td><td><?= $q['attempts'] ?></td>
<td><a href="?edit=<?= $q['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
<a href="<?= BASE_URL ?>/admin/questions.php?quiz_id=<?= $q['id'] ?>" class="btn btn-sm btn-primary">Questions</a>
<a href="?delete=<?= $q['id'] ?>" class="btn btn-sm btn-danger" data-confirm-delete data-name="<?= e($q['title']) ?>"><i class="fas fa-trash"></i></a></td></tr>
<?php endforeach; ?></tbody></table></div>
</div></div></div>

<div class="modal-overlay" id="quizModal"><div class="modal">
<div class="modal-header"><h3><?= $edit?'Edit':'Add' ?> Quiz</h3><button class="modal-close" onclick="this.closest('.modal-overlay').classList.remove('active')">&times;</button></div>
<form method="POST"><?= csrf_field() ?><?php if($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
<div class="form-group"><label>Course</label><select name="course_id" class="form-control" required><?php foreach($courses as $c): ?><option value="<?= $c['id'] ?>" <?= ($edit['course_id']??'')==$c['id']?'selected':'' ?>><?= e($c['title']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Title</label><input name="title" class="form-control" value="<?= e($edit['title']??'') ?>" required></div>
<div class="form-row"><div class="form-group"><label>Passing Score %</label><input name="passing_score" type="number" class="form-control" value="<?= e($edit['passing_score']??70) ?>"></div>
<div class="form-group"><label>Duration (minutes)</label><input name="duration_minutes" type="number" class="form-control" value="<?= e($edit['duration_minutes']??30) ?>"></div></div>
<button type="submit" class="btn btn-primary">Save</button></form></div></div>
<?php if($edit): ?><script>document.getElementById('quizModal').classList.add('active');</script><?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
