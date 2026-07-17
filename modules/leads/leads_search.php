<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset  = ($page - 1) * $perPage;

$allowedStatuses = ['New','Contacted','Proposal Sent','Negotiation','Won','Lost'];

$where = []; $params = []; $types = '';
if ($search !== '') {
    $where[] = "(name LIKE ? OR contact LIKE ? OR service LIKE ?)";
    $like = "%$search%";
    array_push($params, $like, $like, $like);
    $types .= 'sss';
}
if (in_array($status, $allowedStatuses, true)) {
    $where[] = "status = ?";
    $params[] = $status;
    $types .= 's';
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM leads $whereSql");
if ($params) bind_statement($countStmt, $types, $params);
$countStmt->execute();
$total = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $conn->prepare("SELECT * FROM leads $whereSql ORDER BY id DESC LIMIT ? OFFSET ?");
$allParams = array_merge($params, [$perPage, $offset]);
bind_statement($stmt, $types . 'ii', $allParams);
$stmt->execute();
$result = $stmt->get_result();

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = [
        'id' => (int)$row['id'],
        'name' => $row['name'],
        'contact' => $row['contact'],
        'service' => $row['service'],
        'status' => $row['status'],
        'created_at' => date('d M Y', strtotime($row['created_at'])),
    ];
}

header('Content-Type: application/json');
echo json_encode(['rows' => $rows, 'page' => $page, 'totalPages' => $totalPages]);