<?php
include '../../config/db.php';

$pageCSS = ["assets/css/main.css", "assets/css/team.css"];
include '../../includes/header.php';
include '../../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $role  = $_POST['role'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Image Upload
    $image = "default.png";
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../../assets/images/team/";
        $image = time() . "_" . basename($_FILES['image']['name']);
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