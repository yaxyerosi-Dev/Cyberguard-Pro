<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$status = $_GET['status'] ?? '';

if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM courses WHERE id = ?')->execute([(int)$_GET['delete']]);
    logAudit($_SESSION['user_id'], 'Deleted course ID: ' . (int)$_GET['delete']);
    setFlash('success', 'Course deleted.');
    redirect(BASE_URL . '/admin/courses.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $cat = trim($_POST['category'] ?? 'General');
    $stat = $_POST['status'] ?? 'active';
    $thumb = null;
    if (!empty($_FILES['thumbnail']['name'])) {
        $thumb = uploadFile($_FILES['thumbnail'], 'thumbnails', ['image/jpeg','image/png','image/gif','image/webp'], MAX_IMAGE_SIZE);
    }
    if ($id) {
        if ($thumb) {
            $pdo->prepare('UPDATE courses SET title=?,description=?,category=?,status=?,thumbnail=? WHERE id=?')->execute([$title,$desc,$cat,$stat,$thumb,$id]);
        } else {
            $pdo->prepare('UPDATE courses SET title=?,description=?,category=?,status=? WHERE id=?')->execute([$title,$desc,$cat,$stat,$id]);
        }
        logAudit($_SESSION['user_id'], 'Updated course: ' . $title);
    } else {
        $pdo->prepare('INSERT INTO courses (title,description,category,status,thumbnail) VALUES (?,?,?,?,?)')->execute([$title,$desc,$cat,$stat,$thumb]);
        logAudit($_SESSION['user_id'], 'Created course: ' . $title);
    }
    setFlash('success', 'Course saved.');
    redirect(BASE_URL . '/admin/courses.php');
}

$where = 'WHERE 1=1'; $params = [];
if ($search) { $where .= ' AND title LIKE ?'; $params[] = "%$search%"; }
if ($category) { $where .= ' AND category = ?'; $params[] = $category; }
if ($status) { $where .= ' AND status = ?'; $params[] = $status; }

$stmt = $pdo->prepare("SELECT * FROM courses $where ORDER BY created_at DESC");
$stmt->execute($params);
$courses = $stmt->fetchAll();

$edit = null;
if (isset($_GET['edit'])) { $stmt = $pdo->prepare('SELECT * FROM courses WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit = $stmt->fetch(); }

$pageTitle = 'Manage Courses';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div class="dashboard-main">
<div class="dashboard-topbar"><h2>Course Management</h2></div>
<div class="dashboard-content print-report">
<div class="page-header"><h1>Courses</h1>
<div class="page-actions no-print">
    <button class="btn btn-primary btn-sm" onclick="document.getElementById('courseModal').classList.add('active')"><i class="fas fa-plus"></i> Add Course</button>
    <a href="<?= BASE_URL ?>/exports/export.php?report=courses&type=csv" class="btn btn-secondary btn-sm">Export</a>
    <button onclick="window.print()" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i></button>
</div></div>

<div class="filters-bar no-print"><form method="GET" class="d-flex gap-2">
<input name="search" class="form-control" placeholder="Search..." value="<?= e($search) ?>">
<select name="status" class="form-control"><option value="">All</option><option value="active" <?= $status==='active'?'selected':'' ?>>Active</option><option value="inactive" <?= $status==='inactive'?'selected':'' ?>>Inactive</option></select>
<button class="btn btn-primary btn-sm">Filter</button></form></div>

<div class="card"><table class="data-table"><thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Created</th><th class="no-print">Actions</th></tr></thead><tbody>
<?php foreach ($courses as $c): ?>
<tr><td><?= e($c['title']) ?></td><td><?= e($c['category']) ?></td><td><span class="badge badge-<?= $c['status']==='active'?'success':'danger' ?>"><?= $c['status'] ?></span></td><td><?= date('M j, Y', strtotime($c['created_at'])) ?></td>
<td class="no-print"><a href="?edit=<?= $c['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
<a href="<?= BASE_URL ?>/admin/lessons.php?course_id=<?= $c['id'] ?>" class="btn btn-sm btn-primary">Lessons</a>
<a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-danger" data-confirm-delete data-name="<?= e($c['title']) ?>"><i class="fas fa-trash"></i></a></td></tr>
<?php endforeach; ?></tbody></table></div>
</div></div></div>

<div class="modal-overlay no-print" id="courseModal"><div class="modal">
<div class="modal-header"><h3><?= $edit?'Edit':'Add' ?> Course</h3><button class="modal-close" onclick="this.closest('.modal-overlay').classList.remove('active')">&times;</button></div>
<form method="POST" enctype="multipart/form-data"><?= csrf_field() ?><?php if($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
<div class="form-group"><label>Title</label><input name="title" class="form-control" value="<?= e($edit['title']??'') ?>" required></div>
<div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="4" required><?= e($edit['description']??'') ?></textarea></div>
<div class="form-row"><div class="form-group"><label>Category</label><input name="category" class="form-control" value="<?= e($edit['category']??'General') ?>"></div>
<div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="active">Active</option><option value="inactive" <?= ($edit['status']??'')==='inactive'?'selected':'' ?>>Inactive</option></select></div></div>
<div class="form-group"><label>Thumbnail</label><input type="file" name="thumbnail" class="form-control" accept="image/*"></div>
<button type="submit" class="btn btn-primary">Save</button></form></div></div>
<?php if($edit): ?><script>document.getElementById('courseModal').classList.add('active');</script><?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
