<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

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
$result = $stmt->get_result();

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = [
        'id' => (int)$row['id'],
        'name' => $row['name'],
        'company' => $row['company'],
        'email' => $row['email'],
        'phone' => $row['phone'],
        'status' => $row['status'],
        'last_contact' => $row['last_contact'] ? date('d M Y', strtotime($row['last_contact'])) : '-',
        'assigned_name' => $row['assigned_name'] ?? '-',
    ];
}

header('Content-Type: application/json');
echo json_encode([
    'rows' => $rows,
    'page' => $page,
    'totalPages' => $totalPages,
]);