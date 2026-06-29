<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$pageTitle = 'Edit Project';
$pageCSS = ['assets/css/projects.css'];
$errors = [];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirect_to('projects.php');
}

$hasClientId = has_column($conn, 'projects', 'client_id');
$hasServiceType = has_column($conn, 'projects', 'service_type');
$hasBudget = has_column($conn, 'projects', 'budget');
$hasProgress = has_column($conn, 'projects', 'progress');
$hasPriority = has_column($conn, 'projects', 'priority');
$hasAssignedTo = has_column($conn, 'projects', 'assigned_to');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $clientName = trim($_POST['client_name'] ?? '');
    $clientId = (int)($_POST['client_id'] ?? 0);
    $status = trim($_POST['status'] ?? 'requirement');
    $deadline = trim($_POST['deadline'] ?? '');
    $serviceType = trim($_POST['service_type'] ?? '');
    $budget = trim($_POST['budget'] ?? '');
    $priority = trim($_POST['priority'] ?? 'Medium');
    $assignedTo = (int)($_POST['assigned_to'] ?? 0);
    $progress = (int)($_POST['progress'] ?? project_progress($status));

    if ($name === '') {
        $errors[] = 'Project name is required.';
    }

    if ($clientName === '' && $clientId <= 0) {
        $errors[] = 'Client name is required.';
    }

    if ($clientId > 0 && $clientName === '') {
        $stmt = $conn->prepare('SELECT name FROM clients WHERE id = ?');
        $stmt->bind_param('i', $clientId);
        $stmt->execute();
        $clientRow = $stmt->get_result()->fetch_assoc();
        $clientName = $clientRow['name'] ?? '';
    }

    if ($deadline !== '' && strtotime($deadline) === false) {
        $errors[] = 'Deadline is not valid.';
    }

    if (!$errors) {
        $sets = ['name = ?', 'client_name = ?', 'status = ?', 'deadline = ?'];
        $values = [$name, $clientName, $status, $deadline !== '' ? $deadline : null];
        $types = 'ssss';

        if ($hasClientId) {
            $sets[] = 'client_id = ?';
            $values[] = $clientId > 0 ? $clientId : null;
            $types .= 'i';
        }

        if ($hasServiceType) {
            $sets[] = 'service_type = ?';
            $values[] = $serviceType !== '' ? $serviceType : null;
            $types .= 's';
        }

        if ($hasBudget) {
            $sets[] = 'budget = ?';
            $values[] = $budget !== '' ? (float)$budget : null;
            $types .= 'd';
        }

        if ($hasProgress) {
            $sets[] = 'progress = ?';
            $values[] = max(0, min(100, $progress));
            $types .= 'i';
        }

        if ($hasPriority) {
            $sets[] = 'priority = ?';
            $values[] = $priority;
            $types .= 's';
        }

        if ($hasAssignedTo) {
            $sets[] = 'assigned_to = ?';
            $values[] = $assignedTo > 0 ? $assignedTo : null;
            $types .= 'i';
        }

        $values[] = $id;
        $types .= 'i';

        $stmt = $conn->prepare('UPDATE projects SET ' . implode(', ', $sets) . ' WHERE id = ?');

        if ($stmt) {
            bind_statement($stmt, $types, $values);

            if ($stmt->execute()) {
                add_notification($conn, 'Project updated: ' . $name, 'project');
                redirect_to('projects.php');
            }

            $errors[] = 'Unable to update project. Please try again.';
        } else {
            $errors[] = 'Unable to prepare project update request.';
        }
    }
}

$stmt = $conn->prepare('SELECT * FROM projects WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();

if (!$project) {
    redirect_to('projects.php');
}

$clients = $conn->query('SELECT id, name FROM clients ORDER BY name ASC');
$teamMembers = $conn->query('SELECT id, name, role FROM teams ORDER BY name ASC');

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<main class="main projects-page">
    <div class="topbar">
        <div>
            <h1>Edit Project</h1>
            <p>Update project delivery details and ownership.</p>
        </div>
        <a href="projects.php" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i>
            Back
        </a>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <section class="form-panel">
        <form method="POST" class="project-form">
            <?= csrf_field() ?>

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Project Name</label>
                    <input type="text" name="name" id="name" required value="<?= e($_POST['name'] ?? $project['name']) ?>">
                </div>

                <?php if ($hasClientId && $clients && $clients->num_rows > 0): ?>
                    <div class="form-group">
                        <label for="client_id">Existing Client</label>
                        <select name="client_id" id="client_id">
                            <option value="">Select client</option>
                            <?php while ($client = $clients->fetch_assoc()): ?>
                                <?php $selectedClient = (int)($_POST['client_id'] ?? $project['client_id'] ?? 0); ?>
                                <option value="<?= (int)$client['id'] ?>" <?= $selectedClient === (int)$client['id'] ? 'selected' : '' ?>>
                                    <?= e($client['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="client_name">Client Name</label>
                    <input type="text" name="client_name" id="client_name" value="<?= e($_POST['client_name'] ?? $project['client_name']) ?>">
                </div>

                <?php if ($hasServiceType): ?>
                    <div class="form-group">
                        <label for="service_type">Service Type</label>
                        <select name="service_type" id="service_type">
                            <?php $currentService = $_POST['service_type'] ?? $project['service_type'] ?? ''; ?>
                            <?php foreach (['Website', 'App', 'SEO', 'Ads', 'Maintenance', 'CRM'] as $service): ?>
                                <option value="<?= e($service) ?>" <?= $currentService === $service ? 'selected' : '' ?>>
                                    <?= e($service) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="status">Stage</label>
                    <select name="status" id="status">
                        <?php $currentStatus = $_POST['status'] ?? $project['status'] ?? 'requirement'; ?>
                        <?php foreach (project_statuses() as $value => $label): ?>
                            <option value="<?= e($value) ?>" <?= strtolower((string)$currentStatus) === $value ? 'selected' : '' ?>>
                                <?= e($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if ($hasProgress): ?>
                    <div class="form-group">
                        <label for="progress">Progress</label>
                        <input type="number" name="progress" id="progress" min="0" max="100" value="<?= e($_POST['progress'] ?? $project['progress'] ?? project_progress($project['status'])) ?>">
                    </div>
                <?php endif; ?>

                <?php if ($hasBudget): ?>
                    <div class="form-group">
                        <label for="budget">Budget</label>
                        <input type="number" step="0.01" name="budget" id="budget" value="<?= e($_POST['budget'] ?? $project['budget'] ?? '') ?>">
                    </div>
                <?php endif; ?>

                <?php if ($hasPriority): ?>
                    <div class="form-group">
                        <label for="priority">Priority</label>
                        <select name="priority" id="priority">
                            <?php $currentPriority = $_POST['priority'] ?? $project['priority'] ?? 'Medium'; ?>
                            <?php foreach (['Low', 'Medium', 'High'] as $priority): ?>
                                <option value="<?= e($priority) ?>" <?= $currentPriority === $priority ? 'selected' : '' ?>>
                                    <?= e($priority) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <?php if ($hasAssignedTo && $teamMembers && $teamMembers->num_rows > 0): ?>
                    <div class="form-group">
                        <label for="assigned_to">Owner</label>
                        <select name="assigned_to" id="assigned_to">
                            <option value="">Unassigned</option>
                            <?php while ($member = $teamMembers->fetch_assoc()): ?>
                                <?php $selectedOwner = (int)($_POST['assigned_to'] ?? $project['assigned_to'] ?? 0); ?>
                                <option value="<?= (int)$member['id'] ?>" <?= $selectedOwner === (int)$member['id'] ? 'selected' : '' ?>>
                                    <?= e($member['name']) ?> (<?= e($member['role']) ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" name="deadline" id="deadline" value="<?= e($_POST['deadline'] ?? $project['deadline'] ?? '') ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Update Project
                </button>
            </div>
        </form>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>
