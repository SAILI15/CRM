<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$pageCSS = ["assets/css/main.css", "assets/css/clients.css"];
$pageJS  = "assets/js/clients.js";
include '../../includes/header.php';
include '../../includes/sidebar.php';

$search  = trim($_GET['search'] ?? '');
$status  = $_GET['status'] ?? '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset  = ($page - 1) * $perPage;

$where = []; $params = []; $types = '';
if ($search !== '') {
    $where[] = "(name LIKE ? OR company LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $like = "%$search%";
    array_push($params, $like, $like, $like, $like);
    $types .= 'ssss';
}
if (in_array($status, ['active','inactive'], true)) {
    $where[] = "status = ?";
    $params[] = $status;
    $types .= 's';
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM clients $whereSql");
if ($params) bind_statement($countStmt, $types, $params);
$countStmt->execute();
$total = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $conn->prepare("SELECT c.*, t.name AS assigned_name FROM clients c
    LEFT JOIN teams t ON c.assigned_to = t.id
    $whereSql ORDER BY c.id DESC LIMIT ? OFFSET ?");
$allParams = array_merge($params, [$perPage, $offset]);
bind_statement($stmt, $types . 'ii', $allParams);
$stmt->execute();
$clients = $stmt->get_result();
?>
<div class="main">
    <div class="top-bar">
        <h2>Clients</h2>
        <a href="add_clients.php" class="btn btn-primary">+ Add Client</a>
    </div>

    <div class="search-bar">
        <input type="text" id="clientSearch" value="<?= e($search) ?>" placeholder="Search name, company, email, phone">
        <select id="clientStatusFilter">
            <option value="">All Status</option>
            <option value="active" <?= $status==='active'?'selected':'' ?>>Active</option>
            <option value="inactive" <?= $status==='inactive'?'selected':'' ?>>Inactive</option>
        </select>
        <a id="clientsExportLink" href="export_clients.php?<?= http_build_query(['search'=>$search,'status'=>$status]) ?>" class="btn btn-outline">Export CSV</a>
    </div>

    <div class="table-box">
        <table>
            <tr>
                <th>Name</th><th>Company</th><th>Email</th><th>Phone</th>
                <th>Status</th><th>Last Contact</th><th>Assigned To</th><th>Actions</th>
            </tr>
            <tbody id="clientsTableBody">
            <?php if ($clients->num_rows > 0): while ($row = $clients->fetch_assoc()): ?>
            <tr>
                <td><?= e($row['name']) ?></td>
                <td><?= e($row['company']) ?></td>
                <td><?= e($row['email']) ?></td>
                <td><?= e($row['phone']) ?></td>
                <td><span class="badge <?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
                <td><?= $row['last_contact'] ? e(date('d M Y', strtotime($row['last_contact']))) : '-' ?></td>
                <td><?= e($row['assigned_name'] ?? '-') ?></td>
                <td class="action">
                    <a href="edit_clients.php?id=<?= (int)$row['id'] ?>">Edit</a>
                    <form method="POST" action="delete_clients.php" class="inline-form" data-confirm="Delete this client?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <button type="submit" class="btn-outline">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="8">No clients found</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination" id="clientsPagination">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <a href="#" data-page="<?= $p ?>" class="page-btn <?= $p===$page?'active':'' ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
</div>

<script>
window.clientsCsrfField = <?= json_encode(csrf_field()) ?>;
</script>

<?php include '../../includes/footer.php'; ?>