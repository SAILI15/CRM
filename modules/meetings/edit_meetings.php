<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect_to('meetings.php');
$stmt = $conn->prepare("SELECT * FROM meetings WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$meeting = $stmt->get_result()->fetch_assoc();
if (!$meeting) redirect_to('meetings.php');

$pageCSS = ["assets/css/main.css", "assets/css/meetings.css"];
include '../../includes/header.php';
include '../../includes/sidebar.php';

$errors = [];
$clients = $conn->query("SELECT id, name FROM clients ORDER BY name ASC");
$meetingTypes = ['Call','Video Call','In-Person','Demo','Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $clientId = filter_input(INPUT_POST, 'client_id', FILTER_VALIDATE_INT) ?: null;
    $date     = $_POST['meeting_date'] ?? '';
    $time     = $_POST['meeting_time'] ?? '';
    $type     = in_array($_POST['meeting_type'] ?? '', $meetingTypes, true) ? $_POST['meeting_type'] : 'Call';
    $notes    = trim($_POST['notes'] ?? '');

    if (empty($date) || empty($time)) $errors[] = 'Date and time are required.';

    if (!$errors) {
        $stmt = $conn->prepare("UPDATE meetings SET client_id=?, meeting_date=?, meeting_time=?, meeting_type=?, notes=? WHERE id=?");
        $stmt->bind_param('issssi', $clientId, $date, $time, $type, $notes, $id);
        $stmt->execute();
        redirect_to('meetings.php');
    }
}
?>
<div class="main">
    <h2>Edit Meeting</h2>
    <div class="table-box">
        <?php foreach ($errors as $err): ?><div class="alert-danger"><?= e($err) ?></div><?php endforeach; ?>
        <form method="POST" class="form-grid">
            <?= csrf_field() ?>
            <select name="client_id">
                <option value="">No Client</option>
                <?php while ($c = $clients->fetch_assoc()): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= $meeting['client_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
                <?php endwhile; ?>
            </select>
            <input type="date" name="meeting_date" value="<?= e($meeting['meeting_date']) ?>" required>
            <input type="time" name="meeting_time" value="<?= e($meeting['meeting_time']) ?>" required>
            <select name="meeting_type">
                <?php foreach ($meetingTypes as $t): ?>
                    <option value="<?= $t ?>" <?= $meeting['meeting_type']===$t?'selected':'' ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select>
            <textarea name="notes"><?= e($meeting['notes']) ?></textarea>
            <button type="submit" class="btn btn-primary">Update Meeting</button>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>