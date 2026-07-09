<?php
session_start();

if (!empty($_SESSION['user_id'])) {
    header("Location: /crm/index.php");
    exit();
}

include '../config/db.php';
include_once '../includes/functions.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $error = "An account with this email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $role   = 'staff';

            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hashed, $role);

            if ($stmt->execute()) {
                $success = "Account created. You can log in now.";
            } else {
                $error = "Something went wrong. Try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | ClientConnect CRM</title>
<link rel="stylesheet" href="/crm/assets/css/auth.css">
</head>
<body class="auth-body">

<div class="auth-box">
    <h2>Create account</h2>
    <p class="subtitle">Get started with ClientConnect CRM</p>

    <?php if ($error): ?>
        <div class="error-msg"><?= e($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success-msg"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST">
        <?= csrf_field() ?>
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" required value="<?= e($_POST['name'] ?? '') ?>">

        <label for="email">Email</label>
        <input type="email" name="email" id="email" required value="<?= e($_POST['email'] ?? '') ?>">

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required minlength="8">

        <label for="confirm_password">Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password" required minlength="8">

        <button type="submit">Create Account</button>
    </form>
    <?php endif; ?>

    <div class="auth-links">
        <a href="login.php">Back to login</a>
    </div>
</div>

</body>
</html>