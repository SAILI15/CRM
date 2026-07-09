<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$pageCSS = ["assets/css/main.css", "assets/css/team.css"];
include '../../includes/header.php';
include '../../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    verify_csrf();

    $name  = trim($_POST['name']);
    $role  = trim($_POST['role']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    $image = "default.png";
    if (!empty($_FILES['image']['name'])) {
        $targetDir  = "../../assets/images/team/";
        $allowedExt = ['jpg','jpeg','png','webp'];
        $ext  = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $mime = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($ext, $allowedExt, true) || !str_starts_with($mime, 'image/')) {
            die('Invalid file type. Only jpg, jpeg, png, webp allowed.');
        }

        $image = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $image);
    }

    $stmt = $conn->prepare(
        "INSERT INTO teams (name, role, email, phone, image) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssss", $name, $role, $email, $phone, $image);
    $stmt->execute();

    header("Location: teams.php");
    exit();
}
?>

<div class="main">
    <h2>Add Team Member</h2>
    <div class="table-box">
        <form method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="text" name="name" placeholder="Full Name" required><br><br>
            <input type="text" name="role" placeholder="Role" required><br><br>
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="text" name="phone" placeholder="Phone"><br><br>
            <input type="file" name="image" accept="image/*"><br><br>
            <button type="submit" class="btn btn-primary">Add Member</button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>