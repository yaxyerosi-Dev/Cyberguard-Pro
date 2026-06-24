<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$quizId = (int)($_GET['quiz_id'] ?? $_POST['quiz_id'] ?? 0);
$stmt = $pdo->prepare('SELECT q.*, c.title as course_title FROM quizzes q JOIN courses c ON q.course_id=c.id WHERE q.id=?');
$stmt->execute([$quizId]);
$quiz = $stmt->fetch();
if (!$quiz) { redirect(BASE_URL . '/admin/quizzes.php'); }

if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM quiz_questions WHERE id = ?')->execute([(int)$_GET['delete']]);
    setFlash('success', 'Question deleted.');
    redirect(BASE_URL . '/admin/questions.php?quiz_id=' . $quizId);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $type = $_POST['question_type'] ?? 'multiple_choice';
    $data = [$quizId, trim($_POST['question']??''), $type, trim($_POST['option_a']??''), trim($_POST['option_b']??''), trim($_POST['option_c']??''), trim($_POST['option_d']??''), strtoupper(trim($_POST['correct_answer']??'A')), (int)($_POST['marks']??1)];
    if ($id) {
        $pdo->prepare('UPDATE quiz_questions SET question=?,question_type=?,option_a=?,option_b=?,option_c=?,option_d=?,correct_answer=?,marks=? WHERE id=? AND quiz_id=?')->execute([$data[1],$data[2],$data[3],$data[4],$data[5],$data[6],$data[7],$data[8],$id,$quizId]);
    } else {
        $pdo->prepare('INSERT INTO quiz_questions (quiz_id,question,question_type,option_a,option_b,option_c,option_d,correct_answer,marks) VALUES (?,?,?,?,?,?,?,?,?)')->execute($data);
    }
    setFlash('success', 'Question saved.');
    redirect(BASE_URL . '/admin/questions.php?quiz_id=' . $quizId);
}

$questions = $pdo->prepare('SELECT * FROM quiz_questions WHERE quiz_id = ?');
$questions->execute([$quizId]);
$questions = $questions->fetchAll();

$edit = null;
if (isset($_GET['edit'])) { $stmt = $pdo->prepare('SELECT * FROM quiz_questions WHERE id=? AND quiz_id=?'); $stmt->execute([(int)$_GET['edit'], $quizId]); $edit = $stmt->fetch(); }

$pageTitle = 'Quiz Questions';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div class="dashboard-main">
<div class="dashboard-topbar"><h2>Questions: <?= e($quiz['title']) ?></h2><a href="<?= BASE_URL ?>/admin/quizzes.php" class="btn btn-secondary btn-sm">← Quizzes</a></div>
<div class="dashboard-content">
<div class="page-header"><h1>Questions (<?= count($questions) ?>)</h1>
<button class="btn btn-primary btn-sm" onclick="document.getElementById('qModal').classList.add('active')"><i class="fas fa-plus"></i> Add Question</button></div>

<div class="card"><table class="data-table"><thead><tr><th>#</th><th>Question</th><th>Type</th><th>Answer</th><th>Marks</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($questions as $i => $q): ?>
<tr><td><?= $i+1 ?></td><td><?= e(substr($q['question'],0,80)) ?>...</td><td><?= $q['question_type'] ?></td><td><?= $q['correct_answer'] ?></td><td><?= $q['marks'] ?></td>
<td><a href="?quiz_id=<?= $quizId ?>&edit=<?= $q['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
<a href="?quiz_id=<?= $quizId ?>&delete=<?= $q['id'] ?>" class="btn btn-sm btn-danger" data-confirm-delete><i class="fas fa-trash"></i></a></td></tr>
<?php endforeach; ?></tbody></table></div>
</div></div></div>

<div class="modal-overlay" id="qModal"><div class="modal" style="max-width:650px">
<div class="modal-header"><h3><?= $edit?'Edit':'Add' ?> Question</h3><button class="modal-close" onclick="this.closest('.modal-overlay').classList.remove('active')">&times;</button></div>
<form method="POST"><?= csrf_field() ?><input type="hidden" name="quiz_id" value="<?= $quizId ?>"><?php if($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
<div class="form-group"><label>Question</label><textarea name="question" class="form-control" rows="3" required><?= e($edit['question']??'') ?></textarea></div>
<div class="form-row"><div class="form-group"><label>Type</label><select name="question_type" class="form-control" id="qType"><option value="multiple_choice">Multiple Choice</option><option value="true_false" <?= ($edit['question_type']??'')==='true_false'?'selected':'' ?>>True/False</option></select></div>
<div class="form-group"><label>Marks</label><input name="marks" type="number" class="form-control" value="<?= e($edit['marks']??1) ?>"></div></div>
<div class="form-group"><label>Option A / True</label><input name="option_a" class="form-control" value="<?= e($edit['option_a']??'') ?>"></div>
<div class="form-group"><label>Option B / False</label><input name="option_b" class="form-control" value="<?= e($edit['option_b']??'') ?>"></div>
<div class="form-row"><div class="form-group"><label>Option C</label><input name="option_c" class="form-control" value="<?= e($edit['option_c']??'') ?>"></div>
<div class="form-group"><label>Option D</label><input name="option_d" class="form-control" value="<?= e($edit['option_d']??'') ?>"></div></div>
<div class="form-group"><label>Correct Answer (A/B/C/D)</label><input name="correct_answer" class="form-control" value="<?= e($edit['correct_answer']??'A') ?>" required maxlength="1"></div>
<button type="submit" class="btn btn-primary">Save</button></form></div></div>
<?php if($edit): ?><script>document.getElementById('qModal').classList.add('active');</script><?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
