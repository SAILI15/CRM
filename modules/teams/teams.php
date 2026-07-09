<?php
include '../../config/db.php';

$pageCSS = ["assets/css/team.css"];
$pageJS = "assets/js/team.js";

include '../../includes/header.php';
include '../../includes/sidebar.php';

$teamResult = $conn->query("SELECT * FROM teams ORDER BY id DESC");
?>

<main class="main-content">
    <header class="content-header">
        <h1>Team</h1>
        <div class="search-bar">
            <i class='bx bx-search'></i>
            <input type="text" id="searchInput" placeholder="Search team members...">
        </div>
    </header>

    <section class="team-grid" id="teamGrid">
        <?php while ($row = $teamResult->fetch_assoc()): ?>
            <div class="card">
                <div class="card-header">
                <img src="<?= !empty($row['image']) 
                    ? htmlspecialchars($row['image']) 
                    : '/crm/assets/images/team/default.png'; ?>"
                    alt="<?= htmlspecialchars($row['name']) ?>"
                    class="profile-img">

                    <div class="info">
                        <h3><?= htmlspecialchars($row['name']) ?></h3>
                        <p class="role"><?= htmlspecialchars($row['role']) ?></p>

                        <div class="contact-info">
                            <p><?= htmlspecialchars($row['email']) ?></p>
                            <p><?= htmlspecialchars($row['phone']) ?></p>
                        </div>
                    </div>
                </div>

                <div class="card-actions">
    <a href="/crm/modules/teams/profile.php?id=<?= urlencode($row['id']) ?>" class="btn-primary">
    View Profile
</a>

<a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="btn-view">
    Message
</a>

<form method="POST" action="delete_team.php" onsubmit="return confirm('Delete this member?');" style="display:inline;">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
    <button type="submit" class="btn-outline">Delete</button>
</form>
</div>
            </div>
        <?php endwhile; ?>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>