<?php
session_start();
include '../config/db.php';
include_once '../includes/functions.php';

$token = $_GET['token'] ?? ($_POST['token'] ?? '');
$error = "";
$success = "";

$stmt = $conn->prepare("SELECT * FROM password_resets WHERE token = ? AND used = 0 AND expires_at > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$reset = $stmt->get_result()->fetch_assoc();

if (!$reset) {
    $error = "This reset link is invalid or has expired.";
}

if ($reset && $_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();

    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashed, $reset['email']);
        $stmt->execute();

        $stmt = $conn->prepare("UPDATE password_resets SET used = 1 WHERE id = ?");
        $stmt->bind_param("i", $reset['id']);
        $stmt->execute();

        $success = "Password updated. You can log in now.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password | ClientConnect CRM</title>
<link rel="stylesheet" href="/crm/assets/css/auth.css">
</head>
<body class="auth-body">

<div class="auth-box">
    <h2>Reset password</h2>
    <p class="subtitle">Choose a new password</p>

    <?php if ($error): ?>
        <div class="error-msg"><?= e($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success-msg"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($reset && !$success): ?>
    <form method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">

        <label for="password">New Password</label>
        <input type="password" name="password" id="password" required minlength="8">

        <label for="confirm_password">Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password" required minlength="8">

        <button type="submit">Update Password</button>
    </form>
    <?php endif; ?>

    <div class="auth-links">
        <a href="login.php">Back to login</a>
    </div>
</div>

</body>
</html>