<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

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
$result = $stmt->get_result();

$today = strtotime(date('Y-m-d'));
$rows = [];
while ($row = $result->fetch_assoc()) {
    $dueBadge = null;
    if ($row['due_date'] && $row['status'] !== 'completed') {
        $days = (strtotime($row['due_date']) - $today) / 86400;
        if ($days < 0) $dueBadge = 'overdue';
        elseif ($days == 0) $dueBadge = 'due-today';
        elseif ($days <= 3) $dueBadge = 'due-soon';
    }
    $rows[] = [
        'id' => (int)$row['id'],
        'task_name' => $row['task_name'],
        'client_name' => $row['client_name'] ?? '-',
        'due_date' => $row['due_date'] ? date('d M Y', strtotime($row['due_date'])) : '-',
        'due_badge' => $dueBadge,
        'priority' => $row['priority'],
        'assigned_name' => $row['assigned_name'] ?? '-',
        'status' => $row['status'],
        'can_complete' => $row['status'] !== 'completed',
    ];
}

header('Content-Type: application/json');
echo json_encode(['rows' => $rows, 'page' => $page, 'totalPages' => $totalPages]);