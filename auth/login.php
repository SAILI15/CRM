<?php
/*
 * login.php
 * FIX 1: Session regenerated after login (prevents session fixation).
 * FIX 2: Prepared statement (was already using it — kept).
 * FIX 3: Added basic styling (was completely unstyled).
 * FIX 4: Redirect logged-in users away from login page.
 * FIX 5: Stores role in session for authorization.
 * FIX 6: Generic error message (doesn't reveal if email or password is wrong).
 * FIX 7: Absolute redirect path.
 */

session_start();

// If already logged in, go to dashboard
if (!empty($_SESSION['user_id'])) {
    header("Location: /crm/index.php");
    exit();
}

include '../config/db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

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

        // Generic message — never reveal which field is wrong
        if ($user && password_verify($password, $user['password'])) {

            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);

            $_SESSION['user_id']  = $user['id'];
            $_SESSION['name']     = $user['name'];
            $_SESSION['email']    = $user['email'];
            $_SESSION['role']     = $user['role'];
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
<title>Login | CRM System</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: Inter, sans-serif;
    background: #f4f7fb;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
}
.login-box {
    background: #fff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    width: 100%;
    max-width: 400px;
}
.login-box h2 {
    font-size: 26px;
    margin-bottom: 8px;
    color: #0f172a;
}
.login-box p.subtitle {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 24px;
}
label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #0f172a;
    font-size: 14px;
}
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    font-size: 15px;
    margin-bottom: 18px;
    outline: none;
    transition: 0.2s;
}
input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
}
.error-msg {
    background: #fee2e2;
    color: #991b1b;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 14px;
    margin-bottom: 18px;
}
button[type="submit"] {
    width: 100%;
    padding: 13px;
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}
button[type="submit"]:hover { background: #1d4ed8; }
</style>
</head>
<body>

<div class="login-box">
    <h2>Welcome back</h2>
    <p class="subtitle">Sign in to your CRM account</p>

    <?php if ($error): ?>
        <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="email">Email</label>
        <input type="email" name="email" id="email"
               placeholder="you@example.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

        <label for="password">Password</label>
        <input type="password" name="password" id="password"
               placeholder="Your password" required>

        <button type="submit">Sign In</button>
    </form>
</div>

</body>
</html>
