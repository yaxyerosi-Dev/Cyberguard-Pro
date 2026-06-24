<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$userId = $_SESSION['user_id'];
$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$filter = $_GET['filter'] ?? 'all';

$sql = 'SELECT c.*, (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id AND e.user_id = ?) as is_enrolled FROM courses c WHERE c.status = "active"';
$params = [$userId];

if ($search) {
    $sql .= ' AND (c.title LIKE ? OR c.description LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category) {
    $sql .= ' AND c.category = ?';
    $params[] = $category;
}
if ($filter === 'enrolled') {
    $sql .= ' AND EXISTS (SELECT 1 FROM enrollments e WHERE e.course_id = c.id AND e.user_id = ?)';
    $params[] = $userId;
}

$sql .= ' ORDER BY c.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$courses = $stmt->fetchAll();

$stmt = $pdo->query('SELECT DISTINCT category FROM courses WHERE status = "active" ORDER BY category');
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
    require_csrf();
    $courseId = (int)$_POST['course_id'];
    $stmt = $pdo->prepare('SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?');
    $stmt->execute([$userId, $courseId]);
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare('INSERT INTO enrollments (user_id, course_id, status) VALUES (?, ?, "enrolled")');
        $stmt->execute([$userId, $courseId]);
        $stmt = $pdo->prepare('SELECT title FROM courses WHERE id = ?');
        $stmt->execute([$courseId]);
        $course = $stmt->fetch();
        createNotification($userId, 'Enrolled Successfully', 'You have enrolled in "' . ($course['title'] ?? 'course') . '". Start learning now!');
        logAudit($userId, 'Enrolled in course ID: ' . $courseId);
        setFlash('success', 'Successfully enrolled in course!');
    }
    redirect(BASE_URL . '/user/courses.php');
}

$pageTitle = 'Courses';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/user-nav.php';
?>

<div class="dashboard-content">
    <div class="page-header"><h1>Training Courses</h1></div>

    <div class="filters-bar">
        <form method="GET" class="d-flex gap-2 flex-wrap" style="flex:1">
            <input type="text" name="search" class="form-control" placeholder="Search courses..." value="<?= e($search) ?>">
            <select name="category" class="form-control">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="filter" class="form-control">
                <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>All Courses</option>
                <option value="enrolled" <?= $filter === 'enrolled' ? 'selected' : '' ?>>My Enrolled</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Filter</button>
        </form>
    </div>

    <?php if (empty($courses)): ?>
        <div class="card empty-state"><i class="fas fa-book"></i><p>No courses found</p></div>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($courses as $course): ?>
            <div class="card course-card">
                <div class="course-thumb">
                    <?php if ($course['thumbnail']): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= e($course['thumbnail']) ?>" alt="">
                    <?php else: ?>
                        <i class="fas fa-shield-alt"></i>
                    <?php endif; ?>
                </div>
                <div class="course-body">
                    <span class="course-category"><?= e($course['category']) ?></span>
                    <h3><?= e($course['title']) ?></h3>
                    <p><?= e(substr($course['description'], 0, 120)) ?>...</p>
                    <?php if ($course['is_enrolled']): ?>
                        <a href="<?= BASE_URL ?>/user/course-details.php?id=<?= $course['id'] ?>" class="btn btn-primary btn-sm"><i class="fas fa-play"></i> Continue</a>
                    <?php else: ?>
                        <form method="POST" style="display:inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
                            <button type="submit" name="enroll" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Enroll</button>
                        </form>
                        <a href="<?= BASE_URL ?>/user/course-details.php?id=<?= $course['id'] ?>" class="btn btn-secondary btn-sm">Details</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
