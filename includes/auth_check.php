<?php
/*
 * auth_check.php
 * FIX 1: Was checking $_SESSION['user'] — changed to user_id (consistent).
 * FIX 2: Added session timeout (30 minutes of inactivity).
 * FIX 3: Absolute redirect path.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session timeout: 30 minutes
$timeout = 30 * 60;

if (isset($_SESSION['login_time'])) {
    if ((time() - $_SESSION['login_time']) > $timeout) {
        session_unset();
        session_destroy();
        header("Location: /crm/auth/login.php");
        exit();
    }
    // Reset timer on activity
    $_SESSION['login_time'] = time();
}

if (empty($_SESSION['user_id'])) {
    header("Location: /crm/auth/login.php");
    exit();
}
