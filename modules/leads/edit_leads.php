<?php
include '../../config/db.php';

$pageCSS = [
    "assets/css/main.css",
    "assets/css/leads.css"
];

include '../../includes/header.php';
include '../../includes/sidebar.php';

// GET ID
$id = $_GET['id'];

// FETCH DATA
$stmt = $conn->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$lead = $result->fetch_assoc();

// UPDATE LOGIC
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $service = $_POST['service'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE leads SET name=?, contact=?, service=?, status=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $contact, $service, $status, $id);

    if ($stmt->execute()) {
        header("Location: leads.php");
        exit();
    }
}
?>

<div class="main">
    <h2>Edit Lead</h2>

    <div class="table-box">
        <form method="POST">
            <input type="text" name="name" value="<?php echo $lead['name']; ?>"><br><br>
            <input type="text" name="contact" value="<?php echo $lead['contact']; ?>"><br><br>
            <input type="text" name="service" value="<?php echo $lead['service']; ?>"><br><br>

            <select name="status">
                <option value="New" <?php if($lead['status']=='New') echo 'selected'; ?>>New</option>
                <option value="Proposal Sent" <?php if($lead['status']=='Proposal Sent') echo 'selected'; ?>>Proposal Sent</option>
            </select><br><br>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>