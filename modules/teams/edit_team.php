<?php
include '../../config/db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM teams WHERE id=$id");
$member = $result->fetch_assoc();

$pageCSS = ["assets/css/main.css", "assets/css/team.css"];
include '../../includes/header.php';
include '../../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $role  = $_POST['role'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $image = $member['image'];

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../../assets/images/team/";
        $image = time() . "_" . basename($_FILES['image']['name']);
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
            <input type="text" name="name" value="<?= $member['name'] ?>" required><br><br>
            <input type="text" name="role" value="<?= $member['role'] ?>" required><br><br>
            <input type="email" name="email" value="<?= $member['email'] ?>" required><br><br>
            <input type="text" name="phone" value="<?= $member['phone'] ?>"><br><br>
            
            <img src="../../assets/images/team/<?= $member['image'] ?>" width="80"><br><br>
            <input type="file" name="image" accept="image/*"><br><br>

            <button type="submit" class="btn btn-primary">Update Member</button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>