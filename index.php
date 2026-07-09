<?php
include 'config/db.php';
include 'includes/auth_check.php';

$pageCSS  = ["assets/css/dashboard.css"];
$pageJS   = "assets/js/dashboard.js";
$useChart = true;

include 'includes/header.php';
include 'includes/sidebar.php';

$totalLeads    = $conn->query("SELECT COUNT(*) AS c FROM leads")->fetch_assoc()['c']    ?? 0;
$totalClients  = $conn->query("SELECT COUNT(*) AS c FROM clients")->fetch_assoc()['c']  ?? 0;
$totalProjects = $conn->query("SELECT COUNT(*) AS c FROM projects")->fetch_assoc()['c'] ?? 0;
$totalRevenue  = $conn->query("SELECT IFNULL(SUM(total),0) AS c FROM invoices WHERE status='Paid'")->fetch_assoc()['c'] ?? 0;

$recentLeads = $conn->query("SELECT * FROM leads ORDER BY id DESC LIMIT 5");

$months    = [];
$leadsData = [];
$chartQ    = $conn->query("SELECT MONTH(created_at) AS m, COUNT(*) AS c FROM leads GROUP BY MONTH(created_at) ORDER BY m");
if ($chartQ) {
    while ($r = $chartQ->fetch_assoc()) {
        $months[]    = date("M", mktime(0,0,0,$r['m'],1));
        $leadsData[] = (int)$r['c'];
    }
}

$revMonths = [];
$revData   = [];
$revQ      = $conn->query("SELECT MONTH(created_at) AS m, SUM(total) AS c FROM invoices GROUP BY MONTH(created_at) ORDER BY m");
if ($revQ) {
    while ($r = $revQ->fetch_assoc()) {
        $revMonths[] = date("M", mktime(0,0,0,$r['m'],1));
        $revData[]   = (float)$r['c'];
    }
}

$deadlines = $conn->query("SELECT name, client_name, deadline FROM projects WHERE deadline >= CURDATE() ORDER BY deadline ASC LIMIT 5");
$notifications = $conn->query("SELECT * FROM notifications ORDER BY id DESC LIMIT 5");
?>

<main class="main">

    <div class="topbar">
        <h1>Dashboard</h1>
    </div>

    <div class="cards">
        <div class="card">
            <p>Total Leads</p>
            <h2><?= (int)$totalLeads ?></h2>
        </div>
        <div class="card">
            <p>Clients</p>
            <h2><?= (int)$totalClients ?></h2>
        </div>
        <div class="card">
            <p>Projects</p>
            <h2><?= (int)$totalProjects ?></h2>
        </div>
        <div class="card">
            <p>Revenue</p>
            <h2>₹<?= number_format($totalRevenue, 2) ?></h2>
        </div>
    </div>

    <div class="dashboard-grid">

        <div class="box">
            <h3>Leads Growth</h3>
            <canvas id="leadsChart"></canvas>
        </div>

        <div class="box">
            <h3>Revenue</h3>
            <canvas id="revenueChart"></canvas>
        </div>

        <div class="box">
            <h3>Quick Actions</h3>
            <div class="actions">
                <a href="modules/leads/add_leads.php"    class="btn">+ Add Lead</a>
                <a href="modules/clients/add_clients.php" class="btn">+ Add Client</a>
                <a href="modules/invoices/add_invoices.php" class="btn">+ Create Invoice</a>
                <a href="modules/projects/add_projects.php" class="btn">+ Add Project</a>
                <a href="modules/teams/add_team.php"     class="btn">+ Add Team Member</a>
            </div>
        </div>

    </div>

    <div class="dashboard-grid">

        <div class="box">
            <h3>Recent Leads</h3>
            <table class="leads-table">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Service</th>
                        <th>Budget</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($recentLeads && $recentLeads->num_rows > 0): ?>
                    <?php while ($row = $recentLeads->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['service']) ?></td>
                        <td>₹<?= number_format($row['budget'] ?? 0) ?></td>
                        <td>
                            <span class="badge <?= htmlspecialchars($row['status']) ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;color:#94a3b8;">No leads yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="box">
            <h3>Upcoming Deadlines</h3>
            <?php if ($deadlines && $deadlines->num_rows > 0): ?>
                <?php while ($row = $deadlines->fetch_assoc()): ?>
                    <?php $daysLeft = ceil((strtotime($row['deadline']) - time()) / 86400); ?>
                    <div class="deadline-item">
                        <strong><?= htmlspecialchars($row['name']) ?></strong>
                        <small><?= htmlspecialchars($row['client_name']) ?></small>
                        <span><?= date("d M", strtotime($row['deadline'])) ?> (<?= $daysLeft ?> days)</span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No upcoming deadlines.</p>
            <?php endif; ?>
        </div>

        <div class="box">
            <h3>Notifications</h3>
            <?php if ($notifications && $notifications->num_rows > 0): ?>
                <?php while ($row = $notifications->fetch_assoc()): ?>
                    <div class="notif-item">
                        <strong><?= htmlspecialchars($row['message']) ?></strong>
                        <small><?= date("d M, h:i A", strtotime($row['created_at'])) ?></small>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No notifications.</p>
            <?php endif; ?>
        </div>

    </div>

</main>

<script>
window.dashboardData = {
    months:    <?= json_encode($months) ?>,
    leadsData: <?= json_encode($leadsData) ?>,
    revMonths: <?= json_encode($revMonths) ?>,
    revData:   <?= json_encode($revData) ?>
};
</script>

<?php include 'includes/footer.php'; ?>