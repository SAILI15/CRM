<?php
session_start();

if (!empty($_SESSION['user_id'])) {
    header("Location: /crm/index.php");
    exit();
}

include '../config/db.php';
include_once '../includes/functions.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();

    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {

        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id']    = $user['id'];
            $_SESSION['name']       = $user['name'];
            $_SESSION['email']      = $user['email'];
            $_SESSION['role']       = $user['role'];
            $_SESSION['login_time'] = time();

            header("Location: /crm/index.php");
            exit();

        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | ClientConnect CRM</title>
<link rel="stylesheet" href="/crm/assets/css/auth.css">
</head>
<body class="auth-body">

<div class="auth-box">
    <h2>Welcome back</h2>
    <p class="subtitle">Sign in to your CRM account</p>

    <?php if ($error): ?>
        <div class="error-msg"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>
        <label for="email">Email</label>
        <input type="email" name="email" id="email"
               placeholder="you@example.com" required
               value="<?= e($_POST['email'] ?? '') ?>">

        <label for="password">Password</label>
        <input type="password" name="password" id="password"
               placeholder="Your password" required>

        <button type="submit">Sign In</button>
    </form>

    <div class="auth-links">
        <a href="forgot_password.php">Forgot password?</a> &middot;
        <a href="register.php">Create an account</a>
    </div>
</div>

</body>
</html>