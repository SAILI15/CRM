<?php
include '../../config/db.php';

$id = $_GET['id'];
$status = $_GET['status'];

$stmt = $conn->prepare("UPDATE leads SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $id);

$stmt->execute();

header("Location: leads.php");
exit();