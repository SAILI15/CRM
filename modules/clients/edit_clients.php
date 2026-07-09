<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect_to('clients.php');
$stmt = $conn->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$client = $stmt->get_result()->fetch_assoc();
if (!$client) redirect_to('clients.php');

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
        $stmt = $conn->prepare("UPDATE clients SET name=?, company=?, email=?, phone=?, status=?, assigned_to=?, last_contact=?, notes=? WHERE id=?");
        $stmt->bind_param('sssssissi', $name, $company, $email, $phone, $status, $assignedTo, $lastContact, $notes, $id);
        $stmt->execute();
        redirect_to('clients.php');
    }
}
?>
<div class="main">
    <h2>Edit Client</h2>
    <div class="table-box">
        <?php foreach ($errors as $err): ?><div class="alert-danger"><?= e($err) ?></div><?php endforeach; ?>
        <form method="POST" class="form-grid">
            <?= csrf_field() ?>
            <input type="text" name="name" value="<?= e($client['name']) ?>" required>
            <input type="text" name="company" value="<?= e($client['company']) ?>">
            <input type="email" name="email" value="<?= e($client['email']) ?>">
            <input type="text" name="phone" value="<?= e($client['phone']) ?>">
            <select name="status">
                <option value="active" <?= $client['status']==='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= $client['status']==='inactive'?'selected':'' ?>>Inactive</option>
            </select>
            <select name="assigned_to">
                <option value="">Unassigned</option>
                <?php while ($t = $team->fetch_assoc()): ?>
                    <option value="<?= (int)$t['id'] ?>" <?= $client['assigned_to']==$t['id']?'selected':'' ?>><?= e($t['name']) ?></option>
                <?php endwhile; ?>
            </select>
            <input type="date" name="last_contact" value="<?= e($client['last_contact']) ?>">
            <textarea name="notes"><?= e($client['notes']) ?></textarea>
            <button type="submit" class="btn btn-primary">Update Client</button>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>