<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$pageCSS = ["assets/css/main.css", "assets/css/tasks.css"];
$pageJS  = "assets/js/tasks.js";
include '../../includes/header.php';
include '../../includes/sidebar.php';

$search   = trim($_GET['search'] ?? '');
$status   = $_GET['status'] ?? '';
$priority = $_GET['priority'] ?? '';
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 10;
$offset   = ($page - 1) * $perPage;

$where = []; $params = []; $types = '';
if ($search !== '') {
    $where[] = "t.task_name LIKE ?";
    $params[] = "%$search%";
    $types .= 's';
}
if (in_array($status, ['pending','in_progress','completed'], true)) {
    $where[] = "t.status = ?";
    $params[] = $status;
    $types .= 's';
}
if (in_array($priority, ['High','Medium','Low'], true)) {
    $where[] = "t.priority = ?";
    $params[] = $priority;
    $types .= 's';
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM tasks t $whereSql");
if ($params) bind_statement($countStmt, $types, $params);
$countStmt->execute();
$total = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $conn->prepare("SELECT t.*, c.name AS client_name, tm.name AS assigned_name
    FROM tasks t
    LEFT JOIN clients c ON t.client_id = c.id
    LEFT JOIN teams tm ON t.assigned_to = tm.id
    $whereSql
    ORDER BY t.due_date IS NULL, t.due_date ASC
    LIMIT ? OFFSET ?");
$allParams = array_merge($params, [$perPage, $offset]);
bind_statement($stmt, $types . 'ii', $allParams);
$stmt->execute();
$tasks = $stmt->get_result();
?>
<div class="main">
    <div class="top-bar">
        <h2>Tasks</h2>
        <a href="add_tasks.php" class="btn btn-primary">+ Add Task</a>
    </div>

    <div class="search-bar">
        <input type="text" id="taskSearch" value="<?= e($search) ?>" placeholder="Search tasks">
        <select id="taskStatusFilter">
            <option value="">All Status</option>
            <option value="pending" <?= $status==='pending'?'selected':'' ?>>Pending</option>
            <option value="in_progress" <?= $status==='in_progress'?'selected':'' ?>>In Progress</option>
            <option value="completed" <?= $status==='completed'?'selected':'' ?>>Completed</option>
        </select>
        <select id="taskPriorityFilter">
            <option value="">All Priority</option>
            <option value="High" <?= $priority==='High'?'selected':'' ?>>High</option>
            <option value="Medium" <?= $priority==='Medium'?'selected':'' ?>>Medium</option>
            <option value="Low" <?= $priority==='Low'?'selected':'' ?>>Low</option>
        </select>
    </div>

    <div class="table-box">
        <table>
            <tr><th>Task</th><th>Client</th><th>Due Date</th><th>Priority</th><th>Assigned To</th><th>Status</th><th>Actions</th></tr>
            <tbody id="tasksTableBody">
            <?php if ($tasks->num_rows > 0): while ($row = $tasks->fetch_assoc()):
                $dueBadge = '';
                if ($row['due_date'] && $row['status'] !== 'completed') {
                    $days = (strtotime($row['due_date']) - strtotime(date('Y-m-d'))) / 86400;
                    if ($days < 0) $dueBadge = '<span class="badge overdue">Overdue</span>';
                    elseif ($days == 0) $dueBadge = '<span class="badge due-today">Due Today</span>';
                    elseif ($days <= 3) $dueBadge = '<span class="badge due-soon">Due Soon</span>';
                }
            ?>
            <tr>
                <td><?= e($row['task_name']) ?></td>
                <td><?= e($row['client_name'] ?? '-') ?></td>
                <td><?= $row['due_date'] ? e(date('d M Y', strtotime($row['due_date']))) : '-' ?> <?= $dueBadge ?></td>
                <td><span class="badge priority-<?= strtolower($row['priority']) ?>"><?= e($row['priority']) ?></span></td>
                <td><?= e($row['assigned_name'] ?? '-') ?></td>
                <td><span class="badge status-<?= e($row['status']) ?>"><?= e(ucwords(str_replace('_',' ',$row['status']))) ?></span></td>
                <td class="action">
                    <a href="edit_tasks.php?id=<?= (int)$row['id'] ?>">Edit</a>
                    <?php if ($row['status'] !== 'completed'): ?>
                    <form method="POST" action="update_task_status.php" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="btn-outline">Complete</button>
                    </form>
                    <?php endif; ?>
                    <form method="POST" action="delete_tasks.php" class="inline-form" data-confirm="Delete this task?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <button type="submit" class="btn-outline">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="7">No tasks found</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination" id="tasksPagination">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <a href="#" data-page="<?= $p ?>" class="page-btn <?= $p===$page?'active':'' ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
</div>

<script>
window.tasksCsrfField = <?= json_encode(csrf_field()) ?>;
</script>

<?php include '../../includes/footer.php'; ?>