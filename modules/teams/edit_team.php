<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect_to('teams.php');

$stmt = $conn->prepare("SELECT * FROM teams WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$member = $stmt->get_result()->fetch_assoc();
if (!$member) redirect_to('teams.php');

$pageCSS = ["assets/css/main.css", "assets/css/team.css"];
include '../../includes/header.php';
include '../../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    verify_csrf();

    $name  = trim($_POST['name']);
    $role  = trim($_POST['role']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $image = $member['image'];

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
        "UPDATE teams SET name=?, role=?, email=?, phone=?, image=? WHERE id=?"
    );
    $stmt->bind_param("sssssi", $name, $role, $email, $phone, $image, $id);
    $stmt->execute();

    header("Location: teams.php");
    exit();
}
?>

<div class="main">
    <h2>Edit Team Member</h2>
    <div class="table-box">
        <form method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="text" name="name" value="<?= e($member['name']) ?>" required><br><br>
            <input type="text" name="role" value="<?= e($member['role']) ?>" required><br><br>
            <input type="email" name="email" value="<?= e($member['email']) ?>" required><br><br>
            <input type="text" name="phone" value="<?= e($member['phone']) ?>"><br><br>

            <img src="../../assets/images/team/<?= e($member['image']) ?>" width="80"><br><br>
            <input type="file" name="image" accept="image/*"><br><br>

            <button type="submit" class="btn btn-primary">Update Member</button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>