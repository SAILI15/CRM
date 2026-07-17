<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$filter  = $_GET['filter'] ?? 'upcoming';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset  = ($page - 1) * $perPage;

$whereSql = $filter === 'past' ? "WHERE m.meeting_date < CURDATE()" : "WHERE m.meeting_date >= CURDATE()";
$order    = $filter === 'past' ? "ORDER BY m.meeting_date DESC, m.meeting_time DESC" : "ORDER BY m.meeting_date ASC, m.meeting_time ASC";

$total = $conn->query("SELECT COUNT(*) AS total FROM meetings m $whereSql")->fetch_assoc()['total'];
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $conn->prepare("SELECT m.*, c.name AS client_name FROM meetings m
    LEFT JOIN clients c ON m.client_id = c.id
    $whereSql $order LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$result = $stmt->get_result();

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = [
        'id' => (int)$row['id'],
        'client_name' => $row['client_name'] ?? '-',
        'date' => date('d M Y', strtotime($row['meeting_date'])),
        'time' => date('h:i A', strtotime($row['meeting_time'])),
        'type' => $row['meeting_type'],
        'notes' => mb_strimwidth($row['notes'] ?? '', 0, 40, '...'),
    ];
}

header('Content-Type: application/json');
echo json_encode(['rows' => $rows, 'page' => $page, 'totalPages' => $totalPages]);