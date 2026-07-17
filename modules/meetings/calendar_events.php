<?php
include '../../config/db.php';
include '../../includes/auth_check.php';

$result = $conn->query("SELECT m.id, m.meeting_date, m.meeting_time, m.meeting_type, c.name AS client_name
    FROM meetings m
    LEFT JOIN clients c ON m.client_id = c.id");

$events = [];
while ($row = $result->fetch_assoc()) {
    $title = $row['meeting_type'] . ($row['client_name'] ? ' – ' . $row['client_name'] : '');
    $events[] = [
        'title' => $title,
        'start' => $row['meeting_date'] . 'T' . $row['meeting_time'],
        'url'   => 'edit_meetings.php?id=' . $row['id'],
    ];
}

header('Content-Type: application/json');
echo json_encode($events);