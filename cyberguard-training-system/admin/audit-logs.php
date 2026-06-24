<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$page = max(1, (int)($_GET['page'] ?? 1));
$total = (int)$pdo->query('SELECT COUNT(*) FROM audit_logs')->fetchColumn();
$pagination = paginate($total, 20, $page);

$logs = $pdo->query("SELECT al.*, u.full_name FROM audit_logs al LEFT JOIN users u ON al.user_id=u.id ORDER BY al.created_at DESC LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}")->fetchAll();

$pageTitle = 'Audit Logs';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div class="dashboard-main">
<div class="dashboard-topbar"><h2>Audit Logs</h2></div>
<div class="dashboard-content print-report">
<div class="print-header print-only"><h1>Audit Logs Report</h1><p>Generated: <?= date('Y-m-d H:i:s') ?></p></div>
<div class="page-header"><h1>Activity Logs (<?= $total ?>)</h1>
<button onclick="window.print()" class="btn btn-secondary btn-sm no-print"><i class="fas fa-print"></i></button></div>
<div class="card"><table class="data-table"><thead><tr><th>ID</th><th>User</th><th>Action</th><th>IP</th><th>Date</th></tr></thead><tbody>
<?php foreach ($logs as $log): ?>
<tr><td><?= $log['id'] ?></td><td><?= e($log['full_name'] ?? 'System') ?></td><td><?= e($log['action']) ?></td><td><?= e($log['ip_address']) ?></td><td><?= date('M j, Y H:i', strtotime($log['created_at'])) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<?= renderPagination($pagination['page'], $pagination['total_pages'], BASE_URL.'/admin/audit-logs.php') ?>
</div></div></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
