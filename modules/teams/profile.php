<?php
include '../../config/db.php';

$pageCSS = [
    "assets/css/team.css",
    "assets/css/profile.css"
];

include '../../includes/header.php';
include '../../includes/sidebar.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "<div class='main-content'><h2>Invalid Team Member ID</h2></div>";
    include '../../includes/footer.php';
    exit;
}

$stmt = $conn->prepare("SELECT * FROM teams WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$member = $result->fetch_assoc();

if (!$member) {
    echo "<div class='main-content'><h2>Team Member Not Found</h2></div>";
    include '../../includes/footer.php';
    exit;
}

$imagePath = !empty($member['image'])
    ? "/crm/uploads/team/" . $member['image']
    : "https://i.pravatar.cc/150?img=" . rand(1, 70);
?>

<main class="main-content">
    <div class="profile-container">

        <!-- LEFT COLUMN -->
        <div class="profile-left">

            <!-- Profile Header -->
            <div class="profile-card">
                <img src="<?= $imagePath ?>" class="profile-avatar">
                <div class="profile-details">
                    <h2><?= htmlspecialchars($member['name']) ?></h2>
                    <p class="role"><?= htmlspecialchars($member['role']) ?></p>
                    <p><?= htmlspecialchars($member['email']) ?> | <?= htmlspecialchars($member['phone']) ?></p>

                    <div class="profile-buttons">
                        <a href="edit_team.php?id=<?= $member['id'] ?>" class="btn btn-primary">Edit Profile</a>
                        <a href="mailto:<?= htmlspecialchars($member['email']) ?>" class="btn btn-secondary">Send Email</a>
                        <a href="tel:<?= htmlspecialchars($member['phone']) ?>" class="btn btn-info">Call</a>
                        <a href="teams.php" class="btn btn-dark">Back</a>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="profile-tabs">
                <span class="active">Overview</span>
                <span>Activities</span>
                <span>Deals</span>
                <span>Notes</span>
                <span>Files</span>
            </div>

            <!-- Overview Cards -->
            <div class="profile-grid">
                <div class="info-card">
                    <h3>Contact Info</h3>
                    <p>📧 <?= htmlspecialchars($member['email']) ?></p>
                    <p>📞 <?= htmlspecialchars($member['phone']) ?></p>
                    <p>👔 <?= htmlspecialchars($member['role']) ?></p>
                    <p>🏢 CRM Organization</p>
                </div>

                <div class="info-card">
                    <h3>Upcoming Tasks</h3>
                    <p>Follow up with clients</p>
                    <p>Attend project meeting</p>
                </div>

                <div class="info-card">
                    <h3>Recent Emails</h3>
                    <p>Welcome to CRM System</p>
                    <p>Project Status Update</p>
                </div>

                <div class="info-card">
                    <h3>Company Info</h3>
                    <p>ClientConnect CRM</p>
                    <p><?= htmlspecialchars($member['role']) ?></p>
                    <p>Technology</p>
                    <p>Employees: 50+</p>
                </div>

                <div class="info-card">
                    <h3>Deals</h3>
                    <p>Website Redesign – ₹2,50,000</p>
                    <p>CRM Implementation – ₹1,80,000</p>
                </div>

                <div class="info-card">
                    <h3>Recent Activity</h3>
                    <p>Profile updated recently</p>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="profile-right">
            <div class="side-card">
                <h3>Quick Actions</h3>
                <a href="edit_team.php?id=<?= $member['id'] ?>" class="btn btn-primary full-width">Edit Profile</a>
                <a href="mailto:<?= htmlspecialchars($member['email']) ?>" class="btn btn-secondary full-width">Send Email</a>
                <a href="tel:<?= htmlspecialchars($member['phone']) ?>" class="btn btn-info full-width">Call</a>
            </div>
        </div>

    </div>
</main>

<?php include '../../includes/footer.php'; ?>