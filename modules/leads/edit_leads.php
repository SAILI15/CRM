<?php
include '../../config/db.php';

$pageCSS = [
    "assets/css/main.css",
    "assets/css/leads.css"
];

include '../../includes/header.php';
include '../../includes/sidebar.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect_to('leads.php');

$stmt = $conn->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$lead = $result->fetch_assoc();
if (!$lead) redirect_to('leads.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    verify_csrf();

    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $service = trim($_POST['service']);
    $allowed = ['New','Contacted','Proposal Sent','Negotiation','Won','Lost'];
    $status = in_array($_POST['status'] ?? '', $allowed, true) ? $_POST['status'] : $lead['status'];

    $stmt = $conn->prepare("UPDATE leads SET name=?, contact=?, service=?, status=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $contact, $service, $status, $id);

    if ($stmt->execute()) {
        redirect_to('leads.php');
    }
}
?>

<div class="main">
    <h2>Edit Lead</h2>

    <div class="table-box">
        <form method="POST">
            <?= csrf_field() ?>
            <input type="text" name="name" value="<?= e($lead['name']) ?>"><br><br>
            <input type="text" name="contact" value="<?= e($lead['contact']) ?>"><br><br>
            <input type="text" name="service" value="<?= e($lead['service']) ?>"><br><br>

            <select name="status">
                <?php foreach (['New','Contacted','Proposal Sent','Negotiation','Won','Lost'] as $opt): ?>
                    <option value="<?= e($opt) ?>" <?= $lead['status']===$opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                <?php endforeach; ?>
            </select><br><br>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>