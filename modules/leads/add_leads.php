<?php
include '../../config/db.php';

$pageCSS = [
    "assets/css/main.css",
    "assets/css/leads.css"
];

include '../../includes/header.php';
include '../../includes/sidebar.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    verify_csrf();

    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $service = trim($_POST['service']);
    $allowed = ['New','Contacted','Proposal Sent','Negotiation','Won','Lost'];
    $status = in_array($_POST['status'] ?? '', $allowed, true) ? $_POST['status'] : 'New';

    if (empty($name) || empty($contact) || empty($service)) {
        $errors[] = "All fields are required";
    }
    if (!preg_match("/^[0-9]{10}$/", $contact)) {
        $errors[] = "Invalid contact number";
    }

    if (!$errors) {
        $stmt = $conn->prepare("INSERT INTO leads (name, contact, service, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $contact, $service, $status);

        if ($stmt->execute()) {
            add_notification($conn, "New lead added: $name", "lead");
            redirect_to('leads.php');
        } else {
            $errors[] = "Error: " . $stmt->error;
        }
    }
}
?>

<div class="main">
    <h2>Add New Lead</h2>

    <div class="table-box">
        <?php foreach ($errors as $err): ?>
            <div class="alert-danger"><?= e($err) ?></div>
        <?php endforeach; ?>

        <form method="POST">
            <?= csrf_field() ?>
            <input type="text" name="name" placeholder="Client Name" value="<?= e($_POST['name'] ?? '') ?>" required><br><br>
            <input type="text" name="contact" placeholder="Contact" value="<?= e($_POST['contact'] ?? '') ?>" required><br><br>
            <input type="text" name="service" placeholder="Service" value="<?= e($_POST['service'] ?? '') ?>" required><br><br>

            <select name="status">
                <?php foreach (['New','Contacted','Proposal Sent','Negotiation','Won','Lost'] as $opt): ?>
                    <option value="<?= e($opt) ?>"><?= e($opt) ?></option>
                <?php endforeach; ?>
            </select><br><br>
            <button type="submit" class="btn btn-primary">Add Lead</button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>