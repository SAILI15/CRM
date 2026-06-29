<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/auth_check.php';
include_once __DIR__ . '/functions.php';

$base = "/crm/";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | CRM System' : 'CRM System' ?></title>

<link rel="stylesheet" href="<?= $base ?>assets/css/main.css">
<link rel="stylesheet" href="<?= $base ?>assets/css/sidebar.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<?php if (!empty($pageCSS)): ?>
    <?php foreach ((array)$pageCSS as $css): ?>
        <?php if ($css !== 'assets/css/main.css'): ?>
        <link rel="stylesheet" href="<?= $base . htmlspecialchars($css) ?>">
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($useChart)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php endif; ?>

</head>
<body>
<div class="container">

<!-- Mobile-only trigger — visible only when sidebar is off-screen on small devices -->
<button id="mobileMenuTrigger" class="mobile-menu-trigger" aria-label="Open menu">
    <i class="fas fa-bars"></i>
</button>
<!-- NOTE: desktop hamburger lives inside sidebar.php -->

