<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$pageCSS = ["assets/css/main.css", "assets/css/clients.css"];
include '../../includes/header.php';
include '../../includes/sidebar.php';

$errors = [];
$team = $conn->query("SELECT id, name FROM teams ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name    = trim($_POST['name'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $status  = in_array($_POST['status'] ?? '', ['active','inactive'], true) ? $_POST['status'] : 'active';
    $assignedTo  = filter_input(INPUT_POST, 'assigned_to', FILTER_VALIDATE_INT) ?: null;
    $lastContact = $_POST['last_contact'] ?: null;
    $notes = trim($_POST['notes'] ?? '');

    if ($name === '') $errors[] = 'Name is required.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';

    if (!$errors) {
        $stmt = $conn->prepare("INSERT INTO clients (name, company, email, phone, status, assigned_to, last_contact, notes) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssiss', $name, $company, $email, $phone, $status, $assignedTo, $lastContact, $notes);
        $stmt->execute();
        add_notification($conn, "New client added: $name", 'client');
        redirect_to('clients.php');
    }
}
?>
<div class="main">
    <h2>Add Client</h2>
    <div class="table-box">
        <?php foreach ($errors as $err): ?><div class="alert-danger"><?= e($err) ?></div><?php endforeach; ?>
        <form method="POST" class="form-grid">
            <?= csrf_field() ?>
            <input type="text" name="name" placeholder="Full Name" value="<?= e($_POST['name'] ?? '') ?>" required>
            <input type="text" name="company" placeholder="Company" value="<?= e($_POST['company'] ?? '') ?>">
            <input type="email" name="email" placeholder="Email" value="<?= e($_POST['email'] ?? '') ?>">
            <input type="text" name="phone" placeholder="Phone" value="<?= e($_POST['phone'] ?? '') ?>">
            <select name="status">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
            <select name="assigned_to">
                <option value="">Unassigned</option>
                <?php while ($t = $team->fetch_assoc()): ?>
                    <option value="<?= (int)$t['id'] ?>"><?= e($t['name']) ?></option>
                <?php endwhile; ?>
            </select>
            <input type="date" name="last_contact">
            <textarea name="notes" placeholder="Notes"></textarea>
            <button type="submit" class="btn btn-primary">Add Client</button>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>