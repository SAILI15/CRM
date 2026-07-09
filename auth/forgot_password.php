<?php
session_start();
include '../config/db.php';
include_once '../includes/functions.php';

$error = "";
$success = "";
$devResetLink = null; // DEV ONLY — remove before production, see note below

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();

    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        // Same message whether or not the email exists — don't leak who's registered.
        $success = "If an account exists for that email, a reset link has been sent.";

        if ($user) {
            $token     = bin2hex(random_bytes(32));
            $expiresAt = date('Y-m-d H:i:s', time() + 3600);

            $stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $email, $token, $expiresAt);
            $stmt->execute();

            $resetLink = "https://" . $_SERVER['HTTP_HOST'] . "/crm/auth/reset_password.php?token=" . $token;

            $subject = "Reset your ClientConnect CRM password";
            $body    = "Click this link to reset your password (valid 1 hour):\n\n$resetLink\n\nIf you didn't request this, ignore this email.";
            $headers = "From: no-reply@" . $_SERVER['HTTP_HOST'];

            @mail($email, $subject, $body, $headers);

            // DEV ONLY: mail() usually silently fails on local XAMPP/WAMP.
            // DELETE the line below before deploying to production.
            $devResetLink = $resetLink;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password | ClientConnect CRM</title>
<link rel="stylesheet" href="/crm/assets/css/auth.css">
</head>
<body class="auth-body">

<div class="auth-box">
    <h2>Forgot password</h2>
    <p class="subtitle">We'll email you a reset link</p>

    <?php if ($error): ?>
        <div class="error-msg"><?= e($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success-msg"><?= e($success) ?></div>
        <?php if ($devResetLink): ?>
            <div class="error-msg">DEV MODE — remove before production:<br>
                <a href="<?= e($devResetLink) ?>"><?= e($devResetLink) ?></a>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST">
        <?= csrf_field() ?>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required value="<?= e($_POST['email'] ?? '') ?>">
        <button type="submit">Send Reset Link</button>
    </form>
    <?php endif; ?>

    <div class="auth-links">
        <a href="login.php">Back to login</a>
    </div>
</div>

</body>
</html>