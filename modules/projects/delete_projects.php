<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('projects.php');
}

verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirect_to('projects.php');
}

$name = '';
$fetch = $conn->prepare('SELECT name FROM projects WHERE id = ?');
if ($fetch) {
    $fetch->bind_param('i', $id);
    $fetch->execute();
    $row = $fetch->get_result()->fetch_assoc();
    $name = $row['name'] ?? '';
}

$stmt = $conn->prepare('DELETE FROM projects WHERE id = ?');
if ($stmt) {
    $stmt->bind_param('i', $id);
    $stmt->execute();

    if ($name !== '') {
        add_notification($conn, 'Project deleted: ' . $name, 'project');
    }
}

redirect_to('projects.php');
