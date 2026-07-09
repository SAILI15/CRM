<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';
$where = []; $params = []; $types = '';
if ($search !== '') {
    $where[] = "(name LIKE ? OR company LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $like = "%$search%";
    array_push($params, $like, $like, $like, $like);
    $types .= 'ssss';
}
if (in_array($status, ['active','inactive'], true)) {
    $where[] = "status = ?"; $params[] = $status; $types .= 's';
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$stmt = $conn->prepare("SELECT name, company, email, phone, status, last_contact FROM clients $whereSql ORDER BY id DESC");
if ($params) bind_statement($stmt, $types, $params);
$stmt->execute();
$result = $stmt->get_result();

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="clients.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['Name','Company','Email','Phone','Status','Last Contact']);
while ($row = $result->fetch_assoc()) fputcsv($out, $row);
fclose($out);
exit();