<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$userId = $_SESSION['user_id'];
$quizId = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT q.*, c.title as course_title, c.id as course_id FROM quizzes q JOIN courses c ON q.course_id = c.id WHERE q.id = ?');
$stmt->execute([$quizId]);
$quiz = $stmt->fetch();
if (!$quiz) { setFlash('danger', 'Quiz not found.'); redirect(BASE_URL . '/user/courses.php'); }

$stmt = $pdo->prepare('SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?');
$stmt->execute([$userId, $quiz['course_id']]);
if (!$stmt->fetch()) { setFlash('warning', 'Please enroll first.'); redirect(BASE_URL . '/user/course-details.php?id=' . $quiz['course_id']); }

$stmt = $pdo->prepare('SELECT * FROM quiz_questions WHERE quiz_id = ?');
$stmt->execute([$quizId]);
$questions = $stmt->fetchAll();

$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    require_csrf();
    $score = 0;
    $totalMarks = 0;
    foreach ($questions as $q) {
        $totalMarks += $q['marks'];
        $answer = $_POST['q_' . $q['id']] ?? '';
        if (strtoupper($answer) === strtoupper($q['correct_answer'])) {
            $score += $q['marks'];
        }
    }
    $percentage = $totalMarks > 0 ? round(($score / $totalMarks) * 100) : 0;
    $status = $percentage >= $quiz['passing_score'] ? 'passed' : 'failed';

    $stmt = $pdo->prepare('INSERT INTO quiz_attempts (user_id, quiz_id, score, total_marks, status) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$userId, $quizId, $score, $totalMarks, $status]);
    logAudit($userId, "Quiz attempt: $percentage% ($status)");

    if ($status === 'passed') {
        updateCourseProgress($userId, $quiz['course_id']);
        createNotification($userId, 'Quiz Passed!', 'Congratulations! You passed the quiz with ' . $percentage . '%');
    }

    $result = ['score' => $score, 'total' => $totalMarks, 'percentage' => $percentage, 'status' => $status];
}

$stmt = $pdo->prepare('SELECT * FROM quiz_attempts WHERE user_id = ? AND quiz_id = ? ORDER BY attempted_at DESC LIMIT 10');
$stmt->execute([$userId, $quizId]);
$history = $stmt->fetchAll();

$pageTitle = $quiz['title'];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/user-nav.php';
?>

<div class="dashboard-content">
    <div class="page-header">
        <div>
            <small class="text-muted"><?= e($quiz['course_title']) ?></small>
            <h1><?= e($quiz['title']) ?></h1>
        </div>
        <?php if (!$result): ?>
        <div class="quiz-timer" id="quizTimer"><i class="fas fa-clock"></i> <span id="timerDisplay"><?= $quiz['duration_minutes'] ?>:00</span></div>
        <?php endif; ?>
    </div>

    <?php if ($result): ?>
    <div class="card quiz-result <?= $result['status'] ?>">
        <i class="fas fa-<?= $result['status'] === 'passed' ? 'check-circle' : 'times-circle' ?>"></i>
        <h2><?= $result['status'] === 'passed' ? 'Congratulations! You Passed!' : 'Quiz Failed' ?></h2>
        <p>Score: <?= $result['score'] ?>/<?= $result['total'] ?> (<?= $result['percentage'] ?>%)</p>
        <p>Passing score: <?= $quiz['passing_score'] ?>%</p>
        <div class="mt-3">
            <?php if ($result['status'] === 'failed'): ?>
                <a href="<?= BASE_URL ?>/user/quiz.php?id=<?= $quizId ?>" class="btn btn-primary">Retake Quiz</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/user/certificates.php" class="btn btn-primary">View Certificates</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/user/course-details.php?id=<?= $quiz['course_id'] ?>" class="btn btn-secondary">Back to Course</a>
        </div>
    </div>
    <?php else: ?>
    <form method="POST" id="quizForm">
        <?= csrf_field() ?>
        <?php foreach ($questions as $i => $q): ?>
        <div class="card quiz-question mb-3">
            <h3>Question <?= $i + 1 ?> (<?= $q['marks'] ?> mark<?= $q['marks'] > 1 ? 's' : '' ?>)</h3>
            <p class="mt-2 mb-2"><?= e($q['question']) ?></p>
            <div class="quiz-options">
                <?php if ($q['question_type'] === 'true_false'): ?>
                    <label><input type="radio" name="q_<?= $q['id'] ?>" value="A" required> True</label>
                    <label><input type="radio" name="q_<?= $q['id'] ?>" value="B"> False</label>
                <?php else: ?>
                    <?php foreach (['A' => $q['option_a'], 'B' => $q['option_b'], 'C' => $q['option_c'], 'D' => $q['option_d']] as $key => $opt): ?>
                        <?php if ($opt): ?>
                        <label><input type="radio" name="q_<?= $q['id'] ?>" value="<?= $key ?>" <?= $key === 'A' ? 'required' : '' ?>> <?= e($opt) ?></label>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        <button type="submit" name="submit_quiz" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Submit Quiz</button>
    </form>
    <?php endif; ?>

    <?php if (!empty($history)): ?>
    <div class="card mt-3">
        <h3>Quiz History</h3>
        <table class="data-table mt-2">
            <thead><tr><th>Date</th><th>Score</th><th>Percentage</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($history as $h): ?>
            <tr>
                <td><?= date('M j, Y H:i', strtotime($h['attempted_at'])) ?></td>
                <td><?= $h['score'] ?>/<?= $h['total_marks'] ?></td>
                <td><?= $h['total_marks'] > 0 ? round($h['score']/$h['total_marks']*100) : 0 ?>%</td>
                <td><span class="badge badge-<?= $h['status'] === 'passed' ? 'success' : 'danger' ?>"><?= ucfirst($h['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php if (!$result): ?>
<script>
(function() {
    let minutes = <?= (int)$quiz['duration_minutes'] ?>;
    let seconds = 0;
    const display = document.getElementById('timerDisplay');
    const timer = setInterval(function() {
        if (seconds === 0) { if (minutes === 0) { clearInterval(timer); document.getElementById('quizForm').submit(); return; } minutes--; seconds = 59; }
        else seconds--;
        display.textContent = minutes + ':' + String(seconds).padStart(2, '0');
    }, 1000);
})();
</script>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
