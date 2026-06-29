<?php
include '../../config/db.php';

$pageCSS = [
    "assets/css/main.css",
    "assets/css/leads.css"
];

include '../../includes/header.php';
include '../../includes/sidebar.php';

// HANDLE FORM
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $service = trim($_POST['service']);
    $status = trim($_POST['status']);

    // VALIDATION
    if (empty($name) || empty($contact) || empty($service)) {
        die("All fields are required");
    }

    if (!preg_match("/^[0-9]{10}$/", $contact)) {
        die("Invalid contact number");
    }

    // INSERT LEAD
    $stmt = $conn->prepare("INSERT INTO leads (name, contact, service, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $contact, $service, $status);

    if ($stmt->execute()) {

        // ✅ ADD NOTIFICATION HERE
        $message = "New lead added: " . $name;

        $notifStmt = $conn->prepare("INSERT INTO notifications (message, type) VALUES (?, ?)");
        $type = "lead";
        $notifStmt->bind_param("ss", $message, $type);
        $notifStmt->execute();

        // ✅ REDIRECT AFTER EVERYTHING
        header("Location: leads.php");
        exit();

    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<div class="main">
    <h2>Add New Lead</h2>

    <div class="table-box">
        <form method="POST">
            <input type="text" name="name" placeholder="Client Name" required><br><br>
            <input type="text" name="contact" placeholder="Contact" required><br><br>
            <input type="text" name="service" placeholder="Service" required><br><br>

            <select name="status">
                <option value="New">New</option>
                <option value="Proposal Sent">Proposal Sent</option>
            </select><br><br>
            <button type="submit" class="btn btn-primary">Add Lead</button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>