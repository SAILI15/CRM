<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_to('meetings.php');
verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $conn->prepare("DELETE FROM meetings WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
redirect_to('meetings.php');