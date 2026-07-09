<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_to('leads.php');
verify_csrf();

$allowed = ['New','Contacted','Proposal Sent','Negotiation','Won','Lost'];
$id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
if (!$id || !in_array($status, $allowed, true)) redirect_to('leads.php');

$stmt = $conn->prepare("UPDATE leads SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();
redirect_to('leads.php');