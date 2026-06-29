<?php
include '../../config/db.php';
$pageCSS = ["assets/css/main.css", "assets/css/leads.css"];
$pageJS = "assets/js/leads.js";

include '../../includes/header.php';
include '../../includes/sidebar.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM leads WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: leads.php");
        exit();
    } else {
        echo "Error deleting record";
    }
}
?>
<?php include '../../includes/footer.php'; ?>