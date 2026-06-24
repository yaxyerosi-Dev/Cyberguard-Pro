<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$userId = $_SESSION['user_id'];
$lessonId = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT l.*, c.title as course_title, c.id as course_id FROM lessons l JOIN courses c ON l.course_id = c.id WHERE l.id = ?');
$stmt->execute([$lessonId]);
$lesson = $stmt->fetch();
if (!$lesson) { setFlash('danger', 'Lesson not found.'); redirect(BASE_URL . '/user/courses.php'); }

$stmt = $pdo->prepare('SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?');
$stmt->execute([$userId, $lesson['course_id']]);
if (!$stmt->fetch()) { setFlash('warning', 'Please enroll in the course first.'); redirect(BASE_URL . '/user/course-details.php?id=' . $lesson['course_id']); }

$stmt = $pdo->prepare('SELECT * FROM lesson_progress WHERE user_id = ? AND lesson_id = ?');
$stmt->execute([$userId, $lessonId]);
$progress = $stmt->fetch();

$stmt = $pdo->prepare('SELECT id, title FROM lessons WHERE course_id = ? ORDER BY lesson_order');
$stmt->execute([$lesson['course_id']]);
$allLessons = $stmt->fetchAll();
$currentIndex = array_search($lessonId, array_column($allLessons, 'id'));
$prevLesson = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
$nextLesson = $currentIndex < count($allLessons) - 1 ? $allLessons[$currentIndex + 1] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    if (isset($_POST['complete'])) {
        $stmt = $pdo->prepare('INSERT INTO lesson_progress (user_id, lesson_id, course_id, is_completed, completed_at) VALUES (?, ?, ?, 1, NOW()) ON DUPLICATE KEY UPDATE is_completed = 1, completed_at = NOW()');
        $stmt->execute([$userId, $lessonId, $lesson['course_id']]);
        updateCourseProgress($userId, $lesson['course_id']);
        logAudit($userId, 'Completed lesson: ' . $lesson['title']);
        setFlash('success', 'Lesson marked as completed!');
        redirect(BASE_URL . '/user/lesson.php?id=' . $lessonId);
    }
    if (isset($_POST['video_progress'])) {
        $vp = (int)$_POST['video_progress'];
        $stmt = $pdo->prepare('INSERT INTO lesson_progress (user_id, lesson_id, course_id, video_progress) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE video_progress = ?');
        $stmt->execute([$userId, $lessonId, $lesson['course_id'], $vp, $vp]);
        echo json_encode(['ok' => true]);
        exit;
    }
}

$pageTitle = $lesson['title'];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/user-nav.php';
?>

<div class="dashboard-content">
    <div class="page-header">
        <div>
            <small class="text-muted"><?= e($lesson['course_title']) ?></small>
            <h1><?= e($lesson['title']) ?></h1>
        </div>
        <?php if ($progress && $progress['is_completed']): ?>
            <span class="badge badge-success"><i class="fas fa-check"></i> Completed</span>
        <?php endif; ?>
    </div>

    <?php if ($lesson['video_url'] || $lesson['video_file']): ?>
    <div class="card">
        <div class="video-container">
            <?php if ($lesson['video_url']): ?>
                <iframe src="<?= e($lesson['video_url']) ?>" allowfullscreen></iframe>
            <?php elseif ($lesson['video_file']): ?>
                <video controls id="lessonVideo" src="<?= BASE_URL ?>/uploads/<?= e($lesson['video_file']) ?>"></video>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="card mt-3">
        <p class="text-muted mb-2"><?= e($lesson['description']) ?></p>
        <div class="lesson-content"><?= $lesson['content'] ?></div>
    </div>

    <div class="lesson-nav no-print">
        <?php if ($prevLesson): ?>
            <a href="<?= BASE_URL ?>/user/lesson.php?id=<?= $prevLesson['id'] ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Previous</a>
        <?php else: ?><span></span><?php endif; ?>

        <?php if (!$progress || !$progress['is_completed']): ?>
        <form method="POST"><?= csrf_field() ?><button name="complete" class="btn btn-primary"><i class="fas fa-check"></i> Mark as Completed</button></form>
        <?php endif; ?>

        <?php if ($nextLesson): ?>
            <a href="<?= BASE_URL ?>/user/lesson.php?id=<?= $nextLesson['id'] ?>" class="btn btn-primary">Next <i class="fas fa-arrow-right"></i></a>
        <?php elseif (!$nextLesson): ?>
            <?php
            $stmt = $pdo->prepare('SELECT id FROM quizzes WHERE course_id = ? LIMIT 1');
            $stmt->execute([$lesson['course_id']]);
            $quiz = $stmt->fetch();
            if ($quiz): ?>
                <a href="<?= BASE_URL ?>/user/quiz.php?id=<?= $quiz['id'] ?>" class="btn btn-primary">Take Quiz <i class="fas fa-question-circle"></i></a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php if ($lesson['video_file']): ?>
<script>
document.getElementById('lessonVideo')?.addEventListener('timeupdate', function() {
    if (this.currentTime > 0 && Math.floor(this.currentTime) % 10 === 0) {
        fetch(window.location.href, { method: 'POST', headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: 'video_progress=' + Math.floor(this.currentTime) + '&csrf_token=<?= csrf_token() ?>'
        });
    }
});
</script>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
