<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_to('tasks.php');
verify_csrf();

$allowed = ['pending','in_progress','completed'];
$id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
if (!$id || !in_array($status, $allowed, true)) redirect_to('tasks.php');

$stmt = $conn->prepare("UPDATE tasks SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();
redirect_to('tasks.php');