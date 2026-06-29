<?php
include '../../config/db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM teams WHERE id=$id");

header("Location: teams.php");
exit();
?>