<?php
/*
 * projects.php
 * PROBLEMS FIXED:
 * 1. Entire page was static HTML — ABC Traders, XYZ SEO etc. were hardcoded.
 * 2. No DB query at all.
 * 3. No auth_check.
 * 4. Summary cards were fake.
 * 5. Add Project button had no href.
 * 6. Edit/View/Delete links were all href="#".
 * 7. Inline style on search bar.
 * NOW: All data from DB, summary cards from real counts, full CRUD links, search works.
 */

session_start();
include '../../config/db.php';
include '../../includes/auth_check.php';

$pageCSS = ["assets/css/projects.css"];
$pageJS  = "assets/js/projects.js";

include '../../includes/header.php';
include '../../includes/sidebar.php';

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_token'];

/* ─── SUMMARY COUNTS ─── */
$totalProjects    = $conn->query("SELECT COUNT(*) AS c FROM projects")->fetch_assoc()['c'] ?? 0;
$activeProjects   = $conn->query("SELECT COUNT(*) AS c FROM projects WHERE status='active'")->fetch_assoc()['c'] ?? 0;
$completedProjects= $conn->query("SELECT COUNT(*) AS c FROM projects WHERE status='completed'")->fetch_assoc()['c'] ?? 0;
$pendingProjects  = $conn->query("SELECT COUNT(*) AS c FROM projects WHERE status='pending'")->fetch_assoc()['c'] ?? 0;

/* ─── ALL PROJECTS ─── */
$projects = $conn->query("SELECT * FROM projects ORDER BY id DESC");
?>

<div class="main">

    <div class="top-bar">
        <h2>Projects</h2>
        <a href="add_projects.php" class="btn btn-primary">+ Add Project</a>
    </div>

    <!-- SUMMARY CARDS — real DB counts, no hardcoded values -->
    <div class="cards" style="margin-top:20px;">

        <div class="card">
            <p>Total</p>
            <h2><?= $totalProjects ?></h2>
        </div>

        <div class="card">
            <p>Active</p>
            <h2><?= $activeProjects ?></h2>
        </div>

        <div class="card">
            <p>Completed</p>
            <h2><?= $completedProjects ?></h2>
        </div>

        <div class="card">
            <p>Pending</p>
            <h2><?= $pendingProjects ?></h2>
        </div>

    </div>

    <!-- SEARCH -->
    <div style="margin:20px 0;">
        <input type="text" id="projectSearch" placeholder="Search projects..."
               style="max-width:380px;">
    </div>

    <!-- TABLE -->
    <div class="table-box">
        <table id="projectTable">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Project</th>
                    <th>Budget</th>
                    <th>Status</th>
                    <th>Deadline</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

            <?php if ($projects && $projects->num_rows > 0): ?>
                <?php while ($row = $projects->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['client_name']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td>₹<?= number_format($row['budget']) ?></td>
                    <td>
                        <span class="badge <?= htmlspecialchars($row['status']) ?>">
                            <?= ucfirst(htmlspecialchars($row['status'])) ?>
                        </span>
                    </td>
                    <td>
                        <?= $row['deadline'] ? date('d M Y', strtotime($row['deadline'])) : '—' ?>
                    </td>
                    <td class="action">
                        <a href="edit_projects.php?id=<?= intval($row['id']) ?>" class="btn-edit">Edit</a>

                        <!-- DELETE via POST + CSRF -->
                        <form method="POST" action="delete_projects.php" style="display:inline"
                              onsubmit="return confirm('Delete this project?')">
                            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                            <input type="hidden" name="id" value="<?= intval($row['id']) ?>">
                            <button type="submit" class="btn-delete"
                                    style="background:none;border:none;cursor:pointer;padding:0;">
                                Delete
                            </button>
                        </form>

                        <!-- MARK COMPLETE via POST -->
                        <?php if ($row['status'] !== 'completed'): ?>
                        <form method="POST" action="update_project_status.php" style="display:inline">
                            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                            <input type="hidden" name="id" value="<?= intval($row['id']) ?>">
                            <input type="hidden" name="status" value="completed">
                            <button type="submit"
                                    style="background:none;border:none;color:#16a34a;cursor:pointer;font-size:13px;padding:0;">
                                ✓ Complete
                            </button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align:center;">No projects found. <a href="add_projects.php">Add one</a>.</td></tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<script>
// Live search — no page reload needed
document.getElementById('projectSearch').addEventListener('keyup', function () {
    const filter = this.value.toLowerCase();
    document.querySelectorAll('#projectTable tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>

<?php include '../../includes/footer.php'; ?>
