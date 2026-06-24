<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$userId = $_SESSION['user_id'];
$courseId = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ? AND status = "active"');
$stmt->execute([$courseId]);
$course = $stmt->fetch();
if (!$course) { setFlash('danger', 'Course not found.'); redirect(BASE_URL . '/user/courses.php'); }

$stmt = $pdo->prepare('SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?');
$stmt->execute([$userId, $courseId]);
$enrollment = $stmt->fetch();

$stmt = $pdo->prepare('SELECT l.*, lp.is_completed FROM lessons l LEFT JOIN lesson_progress lp ON l.id = lp.lesson_id AND lp.user_id = ? WHERE l.course_id = ? ORDER BY l.lesson_order');
$stmt->execute([$userId, $courseId]);
$lessons = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM quizzes WHERE course_id = ? LIMIT 1');
$stmt->execute([$courseId]);
$quiz = $stmt->fetch();

$quizPassed = false;
if ($quiz) {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM quiz_attempts WHERE user_id = ? AND quiz_id = ? AND status = "passed"');
    $stmt->execute([$userId, $quiz['id']]);
    $quizPassed = (int)$stmt->fetchColumn() > 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
    require_csrf();
    if (!$enrollment) {
        $stmt = $pdo->prepare('INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)');
        $stmt->execute([$userId, $courseId]);
        createNotification($userId, 'Enrolled!', 'You enrolled in "' . $course['title'] . '"');
        redirect(BASE_URL . '/user/course-details.php?id=' . $courseId);
    }
}

$pageTitle = $course['title'];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/user-nav.php';
?>

<div class="dashboard-content">
    <div class="page-header">
        <div>
            <span class="badge badge-info"><?= e($course['category']) ?></span>
            <h1><?= e($course['title']) ?></h1>
        </div>
        <?php if (!$enrollment): ?>
            <form method="POST"><?= csrf_field() ?><button name="enroll" class="btn btn-primary"><i class="fas fa-plus"></i> Enroll Now</button></form>
        <?php endif; ?>
    </div>

    <div class="grid-2">
        <div class="card">
            <h3>About This Course</h3>
            <p class="mt-2"><?= nl2br(e($course['description'])) ?></p>
            <?php if ($enrollment): ?>
            <div class="mt-3">
                <div class="progress-label"><span>Progress</span><span><?= $enrollment['progress_percentage'] ?>%</span></div>
                <div class="progress-bar"><div class="progress-fill" style="width:<?= $enrollment['progress_percentage'] ?>%"></div></div>
                <span class="badge badge-<?= $enrollment['status'] === 'completed' ? 'success' : 'warning' ?> mt-2"><?= ucfirst($enrollment['status']) ?></span>
            </div>
            <?php endif; ?>
        </div>
        <div class="card">
            <h3>Course Content</h3>
            <p class="text-muted"><?= count($lessons) ?> lessons<?= $quiz ? ' + 1 quiz' : '' ?></p>
            <?php if ($enrollment && !empty($lessons)): ?>
                <a href="<?= BASE_URL ?>/user/lesson.php?id=<?= $lessons[0]['id'] ?>" class="btn btn-primary mt-2"><i class="fas fa-play"></i> Start Learning</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card mt-3">
        <h3>Lessons</h3>
        <div class="table-responsive mt-2">
            <table class="data-table">
                <thead><tr><th>#</th><th>Lesson</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($lessons as $i => $lesson): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($lesson['title']) ?></td>
                    <td><?= $lesson['is_completed'] ? '<span class="badge badge-success">Completed</span>' : '<span class="badge badge-warning">Pending</span>' ?></td>
                    <td>
                        <?php if ($enrollment): ?>
                            <a href="<?= BASE_URL ?>/user/lesson.php?id=<?= $lesson['id'] ?>" class="btn btn-primary btn-sm"><?= $lesson['is_completed'] ? 'Review' : 'Start' ?></a>
                        <?php else: ?>
                            <span class="text-muted">Enroll to access</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($quiz && $enrollment): ?>
    <div class="card mt-3">
        <h3><i class="fas fa-question-circle"></i> Final Quiz: <?= e($quiz['title']) ?></h3>
        <p class="text-muted">Passing score: <?= $quiz['passing_score'] ?>% | Duration: <?= $quiz['duration_minutes'] ?> minutes</p>
        <?php if ($quizPassed): ?>
            <span class="badge badge-success"><i class="fas fa-check"></i> Passed</span>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/user/quiz.php?id=<?= $quiz['id'] ?>" class="btn btn-primary btn-sm mt-2">Take Quiz</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
