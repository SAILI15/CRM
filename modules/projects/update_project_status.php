<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_to('projects.php');
verify_csrf();

$id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
if (!$id || !array_key_exists($status, project_statuses())) redirect_to('projects.php');

$stmt = $conn->prepare("UPDATE projects SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();
redirect_to('projects.php');