<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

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

    if ($taskName === '') $errors[] = 'Task name is required.';

    if (!$errors) {
        $stmt = $conn->prepare("INSERT INTO tasks (task_name, client_id, due_date, priority, assigned_to) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sissi', $taskName, $clientId, $dueDate, $priority, $assignedTo);
        $stmt->execute();
        add_notification($conn, "New task added: $taskName", 'task');
        redirect_to('tasks.php');
    }
}
?>
<div class="main">
    <h2>Add Task</h2>
    <div class="table-box">
        <?php foreach ($errors as $err): ?><div class="alert-danger"><?= e($err) ?></div><?php endforeach; ?>
        <form method="POST" class="form-grid">
            <?= csrf_field() ?>
            <input type="text" name="task_name" placeholder="Task Name" value="<?= e($_POST['task_name'] ?? '') ?>" required>
            <select name="client_id">
                <option value="">No Client</option>
                <?php while ($c = $clients->fetch_assoc()): ?>
                    <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
                <?php endwhile; ?>
            </select>
            <input type="date" name="due_date">
            <select name="priority">
                <option value="High">High</option>
                <option value="Medium" selected>Medium</option>
                <option value="Low">Low</option>
            </select>
            <select name="assigned_to">
                <option value="">Unassigned</option>
                <?php while ($t = $team->fetch_assoc()): ?>
                    <option value="<?= (int)$t['id'] ?>"><?= e($t['name']) ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary">Add Task</button>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>