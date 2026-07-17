<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect_to('tasks.php');
$stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$task = $stmt->get_result()->fetch_assoc();
if (!$task) redirect_to('tasks.php');

$pageCSS = ["assets/css/main.css", "assets/css/tasks.css"];
include '../../includes/header.php';
include '../../includes/sidebar.php';

$errors = [];
$clients = $conn->query("SELECT id, name FROM clients ORDER BY name ASC");
$team = $conn->query("SELECT id, name FROM teams ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $taskName   = trim($_POST['task_name'] ?? '');
    $clientId   = filter_input(INPUT_POST, 'client_id', FILTER_VALIDATE_INT) ?: null;
    $dueDate    = $_POST['due_date'] ?: null;
    $priority   = in_array($_POST['priority'] ?? '', ['High','Medium','Low'], true) ? $_POST['priority'] : 'Medium';
    $assignedTo = filter_input(INPUT_POST, 'assigned_to', FILTER_VALIDATE_INT) ?: null;
    $status     = in_array($_POST['status'] ?? '', ['pending','in_progress','completed'], true) ? $_POST['status'] : 'pending';

    if ($taskName === '') $errors[] = 'Task name is required.';

    if (!$errors) {
        $stmt = $conn->prepare("UPDATE tasks SET task_name=?, client_id=?, due_date=?, priority=?, assigned_to=?, status=? WHERE id=?");
        $stmt->bind_param('sissisi', $taskName, $clientId, $dueDate, $priority, $assignedTo, $status, $id);
        $stmt->execute();
        redirect_to('tasks.php');
    }
}
?>
<div class="main">
    <h2>Edit Task</h2>
    <div class="table-box">
        <?php foreach ($errors as $err): ?><div class="alert-danger"><?= e($err) ?></div><?php endforeach; ?>
        <form method="POST" class="form-grid">
            <?= csrf_field() ?>
            <input type="text" name="task_name" value="<?= e($task['task_name']) ?>" required>
            <select name="client_id">
                <option value="">No Client</option>
                <?php while ($c = $clients->fetch_assoc()): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= $task['client_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
                <?php endwhile; ?>
            </select>
            <input type="date" name="due_date" value="<?= e($task['due_date']) ?>">
            <select name="priority">
                <?php foreach (['High','Medium','Low'] as $p): ?>
                    <option value="<?= $p ?>" <?= $task['priority']===$p?'selected':'' ?>><?= $p ?></option>
                <?php endforeach; ?>
            </select>
            <select name="assigned_to">
                <option value="">Unassigned</option>
                <?php while ($t = $team->fetch_assoc()): ?>
                    <option value="<?= (int)$t['id'] ?>" <?= $task['assigned_to']==$t['id']?'selected':'' ?>><?= e($t['name']) ?></option>
                <?php endwhile; ?>
            </select>
            <select name="status">
                <option value="pending" <?= $task['status']==='pending'?'selected':'' ?>>Pending</option>
                <option value="in_progress" <?= $task['status']==='in_progress'?'selected':'' ?>>In Progress</option>
                <option value="completed" <?= $task['status']==='completed'?'selected':'' ?>>Completed</option>
            </select>
            <button type="submit" class="btn btn-primary">Update Task</button>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>