<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$courseId = (int)($_GET['course_id'] ?? $_POST['course_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
$stmt->execute([$courseId]);
$course = $stmt->fetch();
if (!$course) { setFlash('danger', 'Select a course.'); redirect(BASE_URL . '/admin/courses.php'); }

if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM lessons WHERE id = ?')->execute([(int)$_GET['delete']]);
    setFlash('success', 'Lesson deleted.');
    redirect(BASE_URL . '/admin/lessons.php?course_id=' . $courseId);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $data = [trim($_POST['title']??''), trim($_POST['description']??''), $_POST['content']??'', trim($_POST['video_url']??''), (int)($_POST['lesson_order']??0), $courseId];
    $videoFile = null;
    if (!empty($_FILES['video_file']['name'])) {
        $videoFile = uploadFile($_FILES['video_file'], 'videos', ['video/mp4','video/webm'], MAX_VIDEO_SIZE);
    }
    if ($id) {
        if ($videoFile) {
            $pdo->prepare('UPDATE lessons SET title=?,description=?,content=?,video_url=?,lesson_order=?,video_file=? WHERE id=? AND course_id=?')->execute([$data[0],$data[1],$data[2],$data[3],$data[4],$videoFile,$id,$courseId]);
        } else {
            $pdo->prepare('UPDATE lessons SET title=?,description=?,content=?,video_url=?,lesson_order=? WHERE id=? AND course_id=?')->execute([$data[0],$data[1],$data[2],$data[3],$data[4],$id,$courseId]);
        }
    } else {
        $pdo->prepare('INSERT INTO lessons (title,description,content,video_url,lesson_order,course_id,video_file) VALUES (?,?,?,?,?,?,?)')->execute([$data[0],$data[1],$data[2],$data[3],$data[4],$courseId,$videoFile]);
    }
    setFlash('success', 'Lesson saved.');
    redirect(BASE_URL . '/admin/lessons.php?course_id=' . $courseId);
}

$stmt = $pdo->prepare('SELECT l.*, (SELECT COUNT(*) FROM lesson_progress lp WHERE lp.lesson_id=l.id AND lp.is_completed=1) as completions FROM lessons l WHERE l.course_id = ? ORDER BY l.lesson_order');
$stmt->execute([$courseId]);
$lessons = $stmt->fetchAll();

$edit = null;
if (isset($_GET['edit'])) { $stmt = $pdo->prepare('SELECT * FROM lessons WHERE id=? AND course_id=?'); $stmt->execute([(int)$_GET['edit'], $courseId]); $edit = $stmt->fetch(); }

$pageTitle = 'Manage Lessons';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div class="dashboard-main">
<div class="dashboard-topbar"><h2>Lessons: <?= e($course['title']) ?></h2><a href="<?= BASE_URL ?>/admin/courses.php" class="btn btn-secondary btn-sm">← Courses</a></div>
<div class="dashboard-content">
<div class="page-header"><h1>Lessons (<?= count($lessons) ?>)</h1>
<button class="btn btn-primary btn-sm no-print" onclick="document.getElementById('lessonModal').classList.add('active')"><i class="fas fa-plus"></i> Add Lesson</button></div>

<div class="card"><table class="data-table"><thead><tr><th>Order</th><th>Title</th><th>Completions</th><th class="no-print">Actions</th></tr></thead><tbody>
<?php foreach ($lessons as $l): ?>
<tr><td><?= $l['lesson_order'] ?></td><td><?= e($l['title']) ?></td><td><?= $l['completions'] ?></td>
<td class="no-print"><a href="?course_id=<?= $courseId ?>&edit=<?= $l['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
<a href="?course_id=<?= $courseId ?>&delete=<?= $l['id'] ?>" class="btn btn-sm btn-danger" data-confirm-delete data-name="<?= e($l['title']) ?>"><i class="fas fa-trash"></i></a></td></tr>
<?php endforeach; ?></tbody></table></div>
</div></div></div>

<div class="modal-overlay no-print" id="lessonModal"><div class="modal" style="max-width:700px">
<div class="modal-header"><h3><?= $edit?'Edit':'Add' ?> Lesson</h3><button class="modal-close" onclick="this.closest('.modal-overlay').classList.remove('active')">&times;</button></div>
<form method="POST" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="course_id" value="<?= $courseId ?>"><?php if($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
<div class="form-group"><label>Title</label><input name="title" class="form-control" value="<?= e($edit['title']??'') ?>" required></div>
<div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="2"><?= e($edit['description']??'') ?></textarea></div>
<div class="form-group"><label>Content (HTML allowed)</label><textarea name="content" class="form-control" rows="6"><?= e($edit['content']??'') ?></textarea></div>
<div class="form-row"><div class="form-group"><label>Video URL (YouTube embed)</label><input name="video_url" class="form-control" value="<?= e($edit['video_url']??'') ?>" placeholder="https://www.youtube.com/embed/..."></div>
<div class="form-group"><label>Order</label><input name="lesson_order" type="number" class="form-control" value="<?= e($edit['lesson_order']??count($lessons)+1) ?>"></div></div>
<div class="form-group"><label>Upload Video</label><input type="file" name="video_file" class="form-control" accept="video/*"></div>
<button type="submit" class="btn btn-primary">Save</button></form></div></div>
<?php if($edit): ?><script>document.getElementById('lessonModal').classList.add('active');</script><?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
