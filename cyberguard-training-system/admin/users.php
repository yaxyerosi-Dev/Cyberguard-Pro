<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$search = trim($_GET['search'] ?? '');
$role = $_GET['role'] ?? '';
$status = $_GET['status'] ?? '';
$city = trim($_GET['city'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== $_SESSION['user_id']) {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
        logAudit($_SESSION['user_id'], 'Deleted user ID: ' . $id);
        setFlash('success', 'User deleted.');
    }
    redirect(BASE_URL . '/admin/users.php');
}

if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $pdo->prepare('UPDATE users SET status = IF(status="active","inactive","active") WHERE id = ?')->execute([$id]);
    setFlash('success', 'User status updated.');
    redirect(BASE_URL . '/admin/users.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'add' || $action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            trim($_POST['full_name'] ?? ''), trim($_POST['email'] ?? ''), trim($_POST['phone'] ?? ''),
            trim($_POST['city'] ?? ''), $_POST['role'] ?? 'user', $_POST['status'] ?? 'active'
        ];
        if ($action === 'add') {
            $hash = password_hash($_POST['password'] ?: 'User@12345', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (full_name,email,phone,city,password,role,status) VALUES (?,?,?,?,?,?,?)');
            $stmt->execute([...$data, $hash]);
            logAudit($_SESSION['user_id'], 'Added user: ' . $data[1]);
        } else {
            $sql = 'UPDATE users SET full_name=?,email=?,phone=?,city=?,role=?,status=?';
            $params = $data;
            if (!empty($_POST['password'])) {
                $sql .= ', password=?';
                $params[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }
            $sql .= ' WHERE id=?';
            $params[] = $id;
            $pdo->prepare($sql)->execute($params);
            logAudit($_SESSION['user_id'], 'Updated user ID: ' . $id);
        }
        setFlash('success', 'User saved.');
        redirect(BASE_URL . '/admin/users.php');
    }
    if ($action === 'announce') {
        $title = trim($_POST['title'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $users = $pdo->query('SELECT id FROM users WHERE role="user" AND status="active"')->fetchAll();
        foreach ($users as $u) createNotification($u['id'], $title, $message);
        logAudit($_SESSION['user_id'], 'Sent announcement: ' . $title);
        setFlash('success', 'Announcement sent to all users.');
        redirect(BASE_URL . '/admin/users.php');
    }
}

$where = 'WHERE 1=1'; $params = [];
if ($search) { $where .= ' AND (full_name LIKE ? OR email LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($role) { $where .= ' AND role = ?'; $params[] = $role; }
if ($status) { $where .= ' AND status = ?'; $params[] = $status; }
if ($city) { $where .= ' AND city LIKE ?'; $params[] = "%$city%"; }

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM users $where");
$countStmt->execute($params);
$pagination = paginate((int)$countStmt->fetchColumn(), 10, $page);

$stmt = $pdo->prepare("SELECT * FROM users $where ORDER BY created_at DESC LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}");
$stmt->execute($params);
$users = $stmt->fetchAll();

$editUser = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $editUser = $stmt->fetch();
}

$pageTitle = 'Manage Users';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div class="dashboard-main">
<div class="dashboard-topbar"><h2>User Management</h2></div>
<div class="dashboard-content print-report">
<div class="print-header print-only"><h1><?= e(getSetting('site_name')) ?></h1><h2>Users Report</h2><p>Generated: <?= date('Y-m-d H:i:s') ?></p></div>

<div class="page-header">
    <h1>Users (<?= $pagination['total'] ?>)</h1>
    <div class="page-actions no-print">
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('userModal').classList.add('active')"><i class="fas fa-plus"></i> Add User</button>
        <button class="btn btn-secondary btn-sm" onclick="document.getElementById('announceModal').classList.add('active')"><i class="fas fa-bullhorn"></i> Announce</button>
        <a href="<?= BASE_URL ?>/exports/export.php?report=users&type=csv" class="btn btn-secondary btn-sm">CSV</a>
        <a href="<?= BASE_URL ?>/exports/export.php?report=users&type=excel" class="btn btn-secondary btn-sm">Excel</a>
        <a href="<?= BASE_URL ?>/exports/export.php?report=users&type=pdf" class="btn btn-secondary btn-sm">PDF</a>
        <button onclick="window.print()" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i></button>
    </div>
</div>

<div class="filters-bar no-print">
    <form method="GET" class="d-flex gap-2 flex-wrap">
        <input type="text" name="search" class="form-control" placeholder="Search..." value="<?= e($search) ?>">
        <select name="role" class="form-control"><option value="">All Roles</option><option value="admin" <?= $role==='admin'?'selected':'' ?>>Admin</option><option value="user" <?= $role==='user'?'selected':'' ?>>User</option></select>
        <select name="status" class="form-control"><option value="">All Status</option><option value="active" <?= $status==='active'?'selected':'' ?>>Active</option><option value="inactive" <?= $status==='inactive'?'selected':'' ?>>Inactive</option></select>
        <input type="text" name="city" class="form-control" placeholder="City..." value="<?= e($city) ?>">
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    </form>
</div>

<div class="card"><div class="table-responsive">
<table class="data-table"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th>Role</th><th>Status</th><th class="no-print">Actions</th></tr></thead><tbody>
<?php foreach ($users as $u): ?>
<tr>
    <td><?= $u['id'] ?></td><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['phone']) ?></td><td><?= e($u['city']) ?></td>
    <td><span class="badge badge-<?= $u['role']==='admin'?'info':'success' ?>"><?= $u['role'] ?></span></td>
    <td><span class="badge badge-<?= $u['status']==='active'?'success':'danger' ?>"><?= $u['status'] ?></span></td>
    <td class="no-print">
        <a href="?edit=<?= $u['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
        <a href="?toggle=<?= $u['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-power-off"></i></a>
        <?php if ($u['id'] != $_SESSION['user_id']): ?>
        <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-danger" data-confirm-delete data-name="<?= e($u['full_name']) ?>"><i class="fas fa-trash"></i></a>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?= renderPagination($pagination['page'], $pagination['total_pages'], BASE_URL.'/admin/users.php?search='.urlencode($search).'&role='.urlencode($role).'&status='.urlencode($status).'&city='.urlencode($city)) ?>
</div>
</div></div></div>

<div class="modal-overlay no-print" id="userModal"><div class="modal">
<div class="modal-header"><h3><?= $editUser ? 'Edit' : 'Add' ?> User</h3><button class="modal-close" onclick="this.closest('.modal-overlay').classList.remove('active')">&times;</button></div>
<form method="POST"><?= csrf_field() ?><input type="hidden" name="action" value="<?= $editUser?'edit':'add' ?>"><?php if($editUser): ?><input type="hidden" name="id" value="<?= $editUser['id'] ?>"><?php endif; ?>
<div class="form-group"><label>Full Name</label><input name="full_name" class="form-control" value="<?= e($editUser['full_name']??'') ?>" required></div>
<div class="form-row"><div class="form-group"><label>Email</label><input name="email" type="email" class="form-control" value="<?= e($editUser['email']??'') ?>" required></div>
<div class="form-group"><label>Phone</label><input name="phone" class="form-control" value="<?= e($editUser['phone']??'') ?>" required></div></div>
<div class="form-group"><label>City</label><input name="city" class="form-control" value="<?= e($editUser['city']??'') ?>" required></div>
<div class="form-row"><div class="form-group"><label>Role</label><select name="role" class="form-control"><option value="user">User</option><option value="admin" <?= ($editUser['role']??'')==='admin'?'selected':'' ?>>Admin</option></select></div>
<div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="active">Active</option><option value="inactive" <?= ($editUser['status']??'')==='inactive'?'selected':'' ?>>Inactive</option></select></div></div>
<div class="form-group"><label>Password <?= $editUser?'(leave blank to keep)':'' ?></label><input name="password" type="password" class="form-control" <?= $editUser?'':'required minlength="8"' ?>></div>
<button type="submit" class="btn btn-primary">Save</button>
</form></div></div>

<div class="modal-overlay no-print" id="announceModal"><div class="modal">
<div class="modal-header"><h3>Send Announcement</h3><button class="modal-close" onclick="this.closest('.modal-overlay').classList.remove('active')">&times;</button></div>
<form method="POST"><?= csrf_field() ?><input type="hidden" name="action" value="announce">
<div class="form-group"><label>Title</label><input name="title" class="form-control" required></div>
<div class="form-group"><label>Message</label><textarea name="message" class="form-control" rows="4" required></textarea></div>
<button type="submit" class="btn btn-primary">Send to All Users</button>
</form></div></div>

<?php if($editUser): ?><script>document.getElementById('userModal').classList.add('active');</script><?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
