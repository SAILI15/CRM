<?php
/*
 * config/db.php
 *
 * DEVELOPMENT (local XAMPP/WAMP):
 *   host: localhost, user: root, pass: (empty), db: clientconnect_crm
 *
 * PRODUCTION (Hostinger):
 *   host: localhost (usually same on Hostinger)
 *   user: your Hostinger DB username (e.g. u123456789_crm)
 *   pass: your Hostinger DB password
 *   db:   your Hostinger DB name (e.g. u123456789_crm)
 *
 * HOW TO SWITCH:
 *   Change the 4 values below before uploading to Hostinger.
 *   Never commit real passwords to Git.
 */

// ─── DEVELOPMENT ───────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'clientconnect_crm');

// ─── PRODUCTION (uncomment and fill before deploying) ──────
// define('DB_HOST', 'localhost');
// define('DB_USER', 'u123456789_crm');
// define('DB_PASS', 'YourStrongPassword123!');
// define('DB_NAME', 'u123456789_crm');

// ─── CONNECTION ────────────────────────────────────────────
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, 3307);

if ($conn->connect_error) {
    // Log the real error, show generic message to user
    error_log("DB Connection failed: " . $conn->connect_error);

    // In production, NEVER show raw MySQL errors
    die("Service temporarily unavailable. Please try again later.");
}

// Force UTF-8 — prevents garbled characters
$conn->set_charset("utf8mb4");

// ─── ERROR DISPLAY ─────────────────────────────────────────
// Development: show errors
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

// Production: hide errors, log them
ini_set('display_errors', 0);
error_reporting(0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/php_errors.log');
